<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectEvaluation;
use App\Models\EvaluationStage;
use App\Models\User;
use App\Enums\UserStatus;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Notifications\EvaluatorAssigned;
use App\Notifications\ProjectEvaluated;

class EvaluationController extends Controller
{
    // --- VISTAS DEL COORDINADOR ---

    public function index()
    {
        $user = auth()->user();
        
        $query = Project::with(['section.trayecto', 'investigationLine'])
            ->whereIn('estado_id', [
                UserStatus::PENDING->value,
                UserStatus::READY_FOR_EXPERTS->value,
            ]);

        // Si es docente (asesor), solo ve los proyectos de su sección
        if ($user->hasRole('docente')) {
            $query->whereHas('section.activeTeacher', function($q) use ($user) {
                $q->where('usuarios.id', $user->id);
            });
        }

        $projects = $query->orderBy('created_at', 'asc')->paginate(10);

        return view('evaluations.coordinator.index', compact('projects'));
    }

    public function assignForm(Project $project)
    {
        $this->authorizeAssignment($project);

        $stageName = $this->stageNameFor($project->estado_id);

        // Docentes disponibles, excluyendo solo al tutor del proyecto.
        // El asesor de la sección sí puede evaluar a sus propios estudiantes.
        $teachers = User::role('docente')
            ->where('estado_id', UserStatus::ACTIVE->value)
            ->when($project->tutor_id, fn ($q) => $q->where('id', '!=', $project->tutor_id))
            ->orderByDesc('disponible_jurado')
            ->orderBy('nombre')
            ->get();

        // Evaluadores ya asignados a este proyecto en la etapa correspondiente
        $assignedTeacherIds = $project->evaluations()
            ->whereHas('stage', function ($q) use ($stageName) {
                $q->where('nombre', $stageName);
            })->pluck('usuario_id')
            ->toArray();

        return view('evaluations.coordinator.assign', compact('project', 'teachers', 'assignedTeacherIds', 'stageName'));
    }

    public function assign(Request $request, Project $project)
    {
        $this->authorizeAssignment($project);

        if (! in_array($project->estado_id, [UserStatus::PENDING->value, UserStatus::READY_FOR_EXPERTS->value], true)) {
            return back()->with('error', __('This project cannot be assigned evaluators at this stage.'));
        }

        $request->validate([
            'teachers' => ['required', 'array', 'min:1'],
            'teachers.*' => ['required', 'integer', 'exists:usuarios,id'],
        ]);

        $teacherIds = array_values(array_unique(array_map('intval', $request->teachers)));
        $stageName = $this->stageNameFor($project->estado_id);
        $stage = EvaluationStage::where('nombre', $stageName)->first();

        if (! $stage) {
            return back()->with('error', __('The evaluation stage :stage is not configured.', ['stage' => $stageName]));
        }

        $teachers = User::role('docente')
            ->where('estado_id', UserStatus::ACTIVE->value)
            ->whereIn('id', $teacherIds)
            ->get();

        if ($teachers->count() !== count($teacherIds)) {
            return back()->with('error', __('All selected users must be active teachers.'));
        }

        foreach ($teachers as $teacher) {
            if ((int) $teacher->id === (int) $project->tutor_id) {
                return back()->with('error', __('The project tutor cannot be part of the jury.'));
            }

            if (! $teacher->disponible_jurado) {
                return back()->with('error', __('The selected teacher is not available to serve as a jury member.'));
            }
        }

        $isDefense = $project->estado_id === UserStatus::READY_FOR_EXPERTS->value;

        $latestDocument = $isDefense
            ? null
            : $project->documents()
                ->whereHas('type', fn ($query) => $query->where('nombre', 'Protocolo'))
                ->latest()
                ->first();

        if (! $isDefense && ! $latestDocument) {
            return back()->with('error', __('This project has not submitted a protocol yet.'));
        }

        $newEvaluators = [];

        DB::transaction(function () use ($project, $stage, $latestDocument, $teacherIds, &$newEvaluators) {
            $base = $project->evaluations()
                ->where('etapa_id', $stage->id)
                ->when($latestDocument, fn ($query) => $query->where('documento_proyecto_id', $latestDocument->id))
                ->when(! $latestDocument, fn ($query) => $query->whereNull('documento_proyecto_id'));

            // Solo se retiran evaluaciones que aún no han sido emitidas.
            (clone $base)
                ->where('estado_id', UserStatus::PENDING->value)
                ->whereNotIn('usuario_id', $teacherIds)
                ->delete();

            foreach ($teacherIds as $teacherId) {
                $alreadyAssigned = (clone $base)->where('usuario_id', $teacherId)->exists();

                if (! $alreadyAssigned) {
                    ProjectEvaluation::create([
                        'proyecto_id' => $project->id,
                        'usuario_id' => $teacherId,
                        'etapa_id' => $stage->id,
                        'documento_proyecto_id' => $latestDocument?->id,
                        'estado_id' => UserStatus::PENDING->value,
                    ]);

                    $newEvaluators[] = $teacherId;
                }
            }
        });

        foreach (array_unique($newEvaluators) as $teacherId) {
            User::find($teacherId)?->notify(new EvaluatorAssigned($project));
        }

        AuditLog::record(
            'assign_evaluators',
            'Asignó ' . count($teacherIds) . ' evaluador(es) de la etapa ' . $stageName . ' al proyecto: ' . $project->titulo
        );

        return redirect()->route('evaluations.coordinator.index')->with('success', __('Evaluators assigned successfully.'));
    }

    // --- VISTAS DEL DOCENTE EVALUADOR ---

    public function teacherIndex()
    {
        // Evaluaciones asignadas al docente logueado que estén pendientes
        $evaluations = ProjectEvaluation::with(['project.section.trayecto', 'project.investigationLine', 'stage'])
            ->where('usuario_id', auth()->id())
            ->where('estado_id', UserStatus::PENDING->value)
            ->orderBy('created_at', 'asc')
            ->paginate(10);

        return view('evaluations.teacher.index', compact('evaluations'));
    }

    public function reviewForm(ProjectEvaluation $evaluation)
    {
        if ($evaluation->usuario_id !== auth()->id()) {
            abort(403);
        }

        $project = $evaluation->project;
        $project->load('students.enrollment.student');

        $protocolDoc = $evaluation->document; 

        // Respuestas del estudiante (protocolo) y correcciones ya guardadas
        $answers = $protocolDoc
            ? $protocolDoc->answers()->pluck('valor', 'clave_marcador')->all()
            : [];

        $fieldCorrections = $evaluation->fieldCorrections()->pluck('correccion', 'clave_marcador')->all();

        // Etiquetas del schema de la plantilla usada
        $template = $protocolDoc?->protocolTemplate;
        $labels = [];
        if ($template) {
            foreach ($template->esquema_json ?? [] as $campo) {
                $labels[$campo['key']] = $campo['label'] ?? $campo['key'];
            }
        }

        return view('evaluations.teacher.review', compact(
            'evaluation', 'project', 'protocolDoc', 'answers', 'fieldCorrections', 'labels'
        ));
    }

    public function storeReview(Request $request, ProjectEvaluation $evaluation)
    {
        if ($evaluation->usuario_id !== auth()->id()) {
            abort(403);
        }

        if ($evaluation->estado_id !== UserStatus::PENDING->value) {
            return back()->with('error', __('This evaluation has already been submitted.'));
        }

        $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'observaciones' => ['required_if:decision,rejected', 'nullable', 'string'],
            'field_correccions' => ['nullable', 'array'],
            'field_correccions.*' => ['nullable', 'string'],
        ]);

        $project = $evaluation->project;
        $stageName = $evaluation->stage?->nombre ?? 'Protocolo';

        // Un jurado no puede mover el estado del proyecto revisando un envío viejo.
        if ($stageName === 'Protocolo') {
            $latestDocument = $project->documents()
                ->whereHas('type', fn ($query) => $query->where('nombre', 'Protocolo'))
                ->latest()
                ->first();

            if ($latestDocument && (int) $evaluation->documento_proyecto_id !== (int) $latestDocument->id) {
                return back()->with('error', __('This evaluation belongs to an outdated submission. Please review the latest one.'));
            }
        }

        $resolved = false;

        try {
            DB::transaction(function () use ($request, $evaluation, $project, $stageName, &$resolved) {
                $locked = ProjectEvaluation::whereKey($evaluation->id)->lockForUpdate()->firstOrFail();

                if ($locked->estado_id !== UserStatus::PENDING->value) {
                    throw new \RuntimeException('Esta evaluación ya fue enviada.');
                }

                // 1. Guardamos la evaluación EXACTAMENTE en el registro que le corresponde
                $locked->update([
                    'estado_id' => $request->decision === 'approved' ? UserStatus::ACTIVE->value : UserStatus::REJECTED->value,
                    'observaciones' => $request->observaciones,
                    'evaluated_at' => now(),
                ]);

                // 1.1. Guardamos las correcciones por campo si se enviaron
                if ($request->has('field_correccions')) {
                    foreach ($request->field_correccions as $key => $correccion) {
                        if (is_null($correccion) || trim($correccion) === '') {
                            continue;
                        }

                        $locked->fieldCorrections()->updateOrCreate(
                            ['clave_marcador' => $key],
                            [
                                'correccion' => $correccion,
                                'evaluador_id' => auth()->id(),
                                // Se conserva el documento para que el estudiante vea la corrección.
                                'documento_proyecto_id' => $locked->documento_proyecto_id,
                            ]
                        );
                    }
                }

                // 2. Verificamos el estado SOLO de las evaluaciones de esta etapa/documento.
                $query = ProjectEvaluation::where('proyecto_id', $project->id)
                    ->where('etapa_id', $locked->etapa_id);

                if ($locked->documento_proyecto_id) {
                    $query->where('documento_proyecto_id', $locked->documento_proyecto_id);
                } else {
                    $query->whereNull('documento_proyecto_id');
                }

                $currentDocumentEvals = $query->get();

                // No se cierra la etapa hasta que todos los jurados hayan emitido su veredicto.
                if ($currentDocumentEvals->contains(fn ($item) => $item->estado_id === UserStatus::PENDING->value)) {
                    return;
                }

                $hasRejected = $currentDocumentEvals->contains('estado_id', UserStatus::REJECTED->value);

                // 3. Actualizamos el estado del proyecto
                if ($stageName === 'Protocolo') {
                    $project->update([
                        'estado_id' => $hasRejected
                            ? UserStatus::NEEDS_CORRECTIONS->value
                            : UserStatus::ACTIVE->value,
                    ]);

                    AuditLog::record(
                        $hasRejected ? 'reject_protocol' : 'approve_protocol',
                        ($hasRejected ? 'Rechazó' : 'Aprobó') . ' el protocolo del proyecto: ' . $project->titulo
                    );
                } else {
                    $project->update([
                        'estado_id' => $hasRejected
                            ? UserStatus::REJECTED->value
                            : UserStatus::ACTIVE->value,
                    ]);

                    AuditLog::record(
                        $hasRejected ? 'reject_defense' : 'approve_defense',
                        ($hasRejected ? 'Rechazó' : 'Aprobó') . ' la defensa del proyecto: ' . $project->titulo
                    );
                }

                $resolved = true;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        // 4. Notificamos a los estudiantes solo cuando la etapa quedó resuelta.
        if ($resolved) {
            $students = $project->students()->with('enrollment.student')->get();

            foreach ($students as $projectStudent) {
                $projectStudent->enrollment->student?->notify(new ProjectEvaluated($project, $evaluation));
            }
        }

        return redirect()->route('evaluations.teacher.index')->with('success', __('Evaluation submitted successfully.'));
    }

    public function storeFieldCorrection(Request $request, ProjectEvaluation $evaluation)
    {
        if ($evaluation->usuario_id !== auth()->id()) {
            abort(403);
        }

        if ($evaluation->estado_id !== UserStatus::PENDING->value) {
            return back()->with('error', __('This evaluation has already been submitted.'));
        }

        $request->validate([
            'clave_marcador' => ['required', 'string'],
            'correccion' => ['required', 'string'],
        ]);

        $evaluation->fieldCorrections()->updateOrCreate(
            ['clave_marcador' => $request->clave_marcador],
            [
                'correccion' => $request->correccion,
                'evaluador_id' => auth()->id(),
                'documento_proyecto_id' => $evaluation->documento_proyecto_id,
            ]
        );

        return redirect()
            ->route('evaluations.teacher.review', $evaluation)
            ->with('success', __('Field correccion submitted successfully.'));
    }

        /**
     * Verifica si el usuario actual puede asignar evaluadores a este proyecto.
     */
    private function authorizeAssignment(Project $project)
    {
        $user = auth()->user();

        // Coordinadores y admins tienen vía libre
        if ($user->hasAnyRole(['admin', 'coordinador'])) {
            return;
        }

        // Si es docente, validar que sea el asesor de la sección de este proyecto
        if ($user->hasRole('docente')) {
            $activeAdvisor = $project->section->activeTeacher->first();
            
            if ($activeAdvisor && $activeAdvisor->id === $user->id) {
                return;
            }
        }

        abort(403, 'No tienes permiso para asignar evaluadores a este proyecto.');
    }

    public function historyIndex() {
        $projects = Project::whereHas('evaluations', function($query) {
            $query->where('usuario_id', auth()->id());
        })->with(['section.trayecto', 'investigationLine'])->orderBy('updated_at', 'desc')->paginate(10);

        return view('evaluations.teacher.history-index', compact('projects'));
    }

    public function historyShow(Project $project)
    {
        // Seguridad: Verificar que el docente haya evaluado este proyecto
        $hasEvaluated = ProjectEvaluation::where('proyecto_id', $project->id)
            ->where('usuario_id', auth()->id())
            ->exists();

        if (!$hasEvaluated) {
            abort(403, 'No tienes permiso para ver este proyecto.');
        }

        // Cargamos los documentos con sus evaluaciones (igual que en la vista del estudiante)
        $documents = $project->documents()->whereHas('type', function($q) {
            $q->where('nombre', 'Protocolo');
        })->orderBy('created_at', 'desc')->get();

        // Los jurados solo ven sus propias evaluaciones; coordinación/admin ven todo.
        $canSeeAll = auth()->user()->hasAnyRole(['admin', 'coordinador']);

        return view('evaluations.teacher.history-show', compact('project', 'documents', 'canSeeAll'));
    }

    private function stageNameFor(int $statusId): string
    {
        return $statusId === UserStatus::READY_FOR_EXPERTS->value ? 'Defensa Final' : 'Protocolo';
    }
}