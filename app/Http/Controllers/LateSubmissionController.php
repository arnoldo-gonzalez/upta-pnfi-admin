<?php

namespace App\Http\Controllers;

use App\Enums\UserStatus;
use App\Models\AcademicActivity;
use App\Models\AuditLog;
use App\Models\Project;
use App\Models\LateSubmissionRequest;
use App\Notifications\LateSubmissionReviewed;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LateSubmissionController extends Controller
{
    // 1. Estudiante envía la solicitud
    public function store(Request $request, Project $project)
    {
        $isMember = $project->students()
            ->whereHas('enrollment', function ($query) {
                $query->where('usuario_id', auth()->id());
            })
            ->exists();

        if (! $isMember) {
            abort(403, 'No tienes permiso para solicitar una prórroga de este proyecto.');
        }

        if (AcademicActivity::isOpen('protocol_submission')) {
            return back()->with('error', __('The submission periodo is still open; a late request is not needed.'));
        }

        if (! in_array($project->estado_id, [UserStatus::DRAFT->value, UserStatus::NEEDS_CORRECTIONS->value], true)) {
            return back()->with('error', __('This project cannot request a late submission at this stage.'));
        }

        $request->validate([
            'motivo' => ['required', 'string', 'min:20'],
        ]);

        $hasPendingRequest = LateSubmissionRequest::where('proyecto_id', $project->id)
            ->where('estado_id', UserStatus::PENDING->value)
            ->exists();

        // Un permiso ya consumido (flag en false) no impide pedir uno nuevo.
        if ($hasPendingRequest || $project->permitir_envio_tardio) {
            return back()->with('error', __('You already have a pending or unused approved request for this project.'));
        }

        LateSubmissionRequest::create([
            'proyecto_id' => $project->id,
            'usuario_id' => auth()->id(),
            'motivo' => $request->motivo,
            'estado_id' => UserStatus::PENDING->value,
        ]);

        AuditLog::record('request_late_submission', 'Solicitó prórroga para el proyecto: ' . $project->titulo);

        return back()->with('success', __('Your request for late submission has been sent to the coordination.'));
    }

    public function index()
    {
        $requests = LateSubmissionRequest::with(['project', 'user'])
            ->where('estado_id', UserStatus::PENDING->value)
            ->orderBy('created_at', 'asc')
            ->paginate(10);

        return view('coordinator.late-requests', compact('requests'));
    }

    public function review(Request $request, LateSubmissionRequest $lateRequest)
    {
        $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
        ]);

        if ($lateRequest->estado_id !== UserStatus::PENDING->value) {
            return back()->with('error', __('This request has already been reviewed.'));
        }

        $newStatus = $request->decision === 'approved'
            ? UserStatus::ACTIVE->value
            : UserStatus::REJECTED->value;

        DB::transaction(function () use ($lateRequest, $request, $newStatus) {
            $locked = LateSubmissionRequest::whereKey($lateRequest->id)->lockForUpdate()->firstOrFail();

            if ($locked->estado_id !== UserStatus::PENDING->value) {
                abort(409, 'This request has already been reviewed.');
            }

            $locked->update([
                'estado_id' => $newStatus,
                'aprobado_por' => auth()->id(),
                'aprobado_en' => now(),
            ]);

            if ($request->decision === 'approved') {
                $locked->project->update(['permitir_envio_tardio' => true]);
            }
        });

        AuditLog::record(
            'review_late_submission',
            ($request->decision === 'approved' ? 'Aprobó' : 'Rechazó') . ' la prórroga del proyecto: ' . $lateRequest->project->titulo
        );

        $lateRequest->user?->notify(new LateSubmissionReviewed(
            'Solicitud de prórroga revisada',
            'Tu solicitud para el proyecto "' . $lateRequest->project->titulo . '" fue '
                . ($request->decision === 'approved' ? 'aprobada. Ya puedes enviar tu protocolo.' : 'rechazada.')
        ));

        return back()->with('success', __('Request reviewed successfully.'));
    }
}