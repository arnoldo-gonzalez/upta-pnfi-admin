<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventType;
use App\Models\Project;
use App\Notifications\EventScheduled;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with(['type', 'project'])->orderBy('fecha_inicio', 'desc')->paginate(10);
        return view('events.index', compact('events'));
    }

    public function create()
    {
        $event = null;

        return view('events.create', $this->formData($event));
    }

    public function edit(Event $event)
    {
        return view('events.edit', $this->formData($event));
    }

    public function store(Request $request)
    {
        $validated = $this->validateEvent($request);

        $event = Event::create($validated);

        \App\Models\AuditLog::record('create_event', 'Creó el evento: ' . $event->titulo);

        $this->notifyEvent($event);

        return redirect()->route('events.index')->with('success', __('Event created successfully.'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $this->validateEvent($request, allowPast: true);

        $event->update($validated);

        \App\Models\AuditLog::record('update_event', 'Editó el evento: ' . $event->titulo);

        return redirect()->route('events.index')->with('success', __('Event updated successfully.'));
    }

    private function formData(?Event $event): array
    {
        $eventTypes = EventType::all();
        $projects = Project::orderBy('titulo')->get(['id', 'titulo']);

        // Lista blanca de rutas válidas por rol
        $availableRoutes = [
            'coordinador' => [
                'coordinator.protocols' => 'Protocols Report',
                'coordinator.tutorships' => 'Tutorships Report',
                'evaluations.coordinator.index' => 'Evaluator Assignment',
            ],
            'docente' => [
                'evaluations.teacher.index' => 'My Pending Evaluations',
                'tutors.index' => 'Tutoring Requests',
                'tutor-logs.teacher' => 'Logbooks Review',
            ],
            'estudiante' => [
                'projects.index' => 'My Project',
                'tutors.student.index' => 'My Academic Tutor',
            ],
        ];

        // Excluimos 'admin' porque el admin tiene acceso a todo por defecto
        $roles = ['coordinador', 'docente', 'estudiante'];

        return compact('eventTypes', 'roles', 'availableRoutes', 'event', 'projects');
    }

    private function validateEvent(Request $request, bool $allowPast = false): array
    {
        $dateRules = ['required', 'date'];

        if (! $allowPast) {
            $dateRules[] = 'after_or_equal:today';
        }

        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'fecha_inicio' => $dateRules,
            'ubicacion' => ['nullable', 'string', 'max:255'],
            'proyecto_id' => ['nullable', 'exists:proyectos,id'],
            'tipo_evento_id' => ['required', 'exists:tipos_evento,id'],
            'visible_para_roles' => ['required', 'array', 'min:1'],
            'visible_para_roles.*' => ['in:admin,coordinador,docente,estudiante'],
            'enlaces_roles' => ['nullable', 'array'],
            'enlaces_roles.*' => ['nullable', 'string', 'in:coordinator.protocols,coordinator.tutorships,evaluations.coordinator.index,evaluations.teacher.index,tutors.index,tutor-logs.teacher,projects.index,tutors.student.index'],
        ]);

        // Limpiamos los enlaces_roles para quitar los vacíos
        $roleLinks = array_filter($request->input('enlaces_roles', []));

        $validated['enlaces_roles'] = empty($roleLinks) ? null : $roleLinks;

        return $validated;
    }

    public function cartelera()
    {
        $user = auth()->user();
        $roles = $user->getRoleNames()->all();

        $events = Event::with(['type', 'project'])
            ->where('fecha_inicio', '>=', now()->startOfDay())
            ->orderBy('fecha_inicio')
            ->get();

        if (! $user->hasRole('admin')) {
            $events = $events
                ->filter(fn (Event $event) => count(array_intersect($roles, $event->visible_para_roles ?? [])) > 0)
                ->values();
        }

        return view('events.cartelera', compact('events'));
    }

    private function notifyEvent(Event $event): void
    {
        $project = $event->project;

        if (! $project) {
            return;
        }

        $users = collect();

        foreach ($project->students()->with('enrollment.student')->get() as $projectStudent) {
            if ($projectStudent->enrollment?->student) {
                $users->push($projectStudent->enrollment->student);
            }
        }

        if ($project->tutor) {
            $users->push($project->tutor);
        }

        foreach ($project->evaluations()->with('teacher')->get() as $evaluation) {
            if ($evaluation->teacher) {
                $users->push($evaluation->teacher);
            }
        }

        $users->unique('id')->each(fn ($user) => $user->notify(new EventScheduled($event)));
    }

    public function destroy(Event $event)
    {
        $title = $event->titulo;
        $event->delete();

        \App\Models\AuditLog::record('delete_event', 'Eliminó el evento: ' . $title);

        return redirect()->route('events.index')->with('success', __('Event deleted successfully.'));
    }
}