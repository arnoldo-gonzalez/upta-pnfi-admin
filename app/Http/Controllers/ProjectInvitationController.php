<?php

namespace App\Http\Controllers;

use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\ProjectInvitation;
use App\Models\ProjectStudent;
use App\Models\Project;
use App\Models\Enrollment;
use App\Models\Status;
use App\Notifications\InvitationReceived;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProjectInvitationController extends Controller
{
    // Enviar una invitación
    public function store(Request $request)
    {
        $request->validate([
            'inscripcion_receptor_id' => ['required', 'exists:inscripciones,id'],
        ]);

        $senderEnrollment = auth()->user()->enrollments()->where('activo', true)->first();

        if (! $senderEnrollment) {
            abort(403, 'No tienes una inscripción activa.');
        }

        $projectStudent = ProjectStudent::where('inscripcion_id', $senderEnrollment->id)->first();

        if (!$projectStudent) {
            return back()->with('error', __('You do not have an active project.'));
        }

        $project = $projectStudent->project;

        if ($project->estado_id !== UserStatus::DRAFT->value) {
            return back()->with('error', __('You cannot invite members to a project that is already in review.'));
        }

        if (!$project->section->activo) {
            return back()->with('error', __('You cannot invite members because the academic periodo is closed.'));
        }

        // 1. Contar miembros actuales
        $currentMembers = ProjectStudent::where('proyecto_id', $project->id)->count();
        
        // 2. Contar invitaciones pendientes enviadas
        $pendingInvitations = ProjectInvitation::where('proyecto_id', $project->id)
            ->where('estado_id', UserStatus::PENDING->value)
        ->count();

        // 3. La suma no debe superar el límite
        if (($currentMembers + $pendingInvitations) >= $project->section->maximo_equipo) {
            return back()->with('error', __('The team has reached the maximum limit of members and pending invitations for this section.'));
        }

        if ($senderEnrollment->id == $request->inscripcion_receptor_id) {
            return back()->with('error', __('You cannot invite yourself.'));
        }

        $receiverEnrollment = Enrollment::with('student')
            ->whereKey($request->inscripcion_receptor_id)
            ->where('activo', true)
            ->where('seccion_id', $project->seccion_id)
            ->first();

        if (! $receiverEnrollment) {
            return back()->with('error', __('The selected student is not active in your section.'));
        }

        $alreadyInTeam = ProjectStudent::where('proyecto_id', $project->id)
            ->where('inscripcion_id', $receiverEnrollment->id)
            ->exists();

        if ($alreadyInTeam) {
            return back()->with('error', __('This student is already in your team.'));
        }

        $alreadyInAnotherProject = ProjectStudent::where('inscripcion_id', $receiverEnrollment->id)->exists();

        if ($alreadyInAnotherProject) {
            return back()->with('error', __('This student already belongs to another project.'));
        }

        // updateOrCreate permite reenviar una invitación que había sido rechazada.
        $invitation = ProjectInvitation::updateOrCreate(
            [
                'proyecto_id' => $project->id,
                'inscripcion_receptor_id' => $receiverEnrollment->id,
            ],
            [
                'inscripcion_emisor_id' => $senderEnrollment->id,
                'estado_id' => UserStatus::PENDING->value,
            ]
        );

        $receiverEnrollment->student?->notify(new InvitationReceived($project->titulo, auth()->user()->nombre));

        AuditLog::record('invite_student', 'Invitó a ' . $receiverEnrollment->student?->nombre . ' al proyecto: ' . $project->titulo);

        return back()->with('success', __('Invitation sent successfully.'));
    }

    // Aceptar una invitación
    public function accept(ProjectInvitation $invitation)
    {
        $enrollment = auth()->user()->enrollments()->where('activo', true)->first();

        if (! $enrollment) {
            abort(403, 'No tienes una inscripción activa.');
        }

        if ($invitation->inscripcion_receptor_id !== $enrollment->id) {
            abort(403);
        }

        $project = $invitation->project;

        if ($invitation->estado_id !== UserStatus::PENDING->value) {
            return back()->with('error', __('This invitation is no longer available.'));
        }

        if (!$project->section->activo) {
            return back()->with('error', __('You cannot accept this invitation because the academic periodo is closed.'));
        }

        if (ProjectStudent::where('inscripcion_id', $enrollment->id)->exists()) {
            return back()->with('error', __('You already belong to a project.'));
        }

        try {
            DB::transaction(function () use ($invitation, $project, $enrollment) {
                $lockedInvitation = ProjectInvitation::whereKey($invitation->id)->lockForUpdate()->firstOrFail();

                if ($lockedInvitation->estado_id !== UserStatus::PENDING->value) {
                    throw new \RuntimeException('Esta invitación ya no está disponible.');
                }

                if (ProjectStudent::where('inscripcion_id', $enrollment->id)->exists()) {
                    throw new \RuntimeException('Ya perteneces a un proyecto.');
                }

                $currentMembers = ProjectStudent::where('proyecto_id', $project->id)->count();

                if ($currentMembers >= $project->section->maximo_equipo) {
                    throw new \RuntimeException('El equipo alcanzó el tamaño máximo.');
                }

                $lockedInvitation->update(['estado_id' => UserStatus::ACTIVE->value]);

                ProjectStudent::firstOrCreate([
                    'proyecto_id' => $project->id,
                    'inscripcion_id' => $enrollment->id,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        AuditLog::record('accept_invitation', 'Se unió al proyecto: ' . $project->titulo);

        return back()->with('success', __('You have joined the team.'));
    }

    // Rechazar una invitación
    public function reject(ProjectInvitation $invitation)
    {
        $enrollment = auth()->user()->enrollments()->where('activo', true)->first();

        if (! $enrollment) {
            abort(403, 'No tienes una inscripción activa.');
        }

        if ($invitation->inscripcion_receptor_id !== $enrollment->id) {
            abort(403);
        }

        if ($invitation->estado_id !== UserStatus::PENDING->value) {
            return back()->with('error', __('This invitation is no longer available.'));
        }

        $invitation->update(['estado_id' => UserStatus::REJECTED->value]);

        AuditLog::record('reject_invitation', 'Rechazó la invitación al proyecto: ' . $invitation->project->titulo);

        return back()->with('success', __('Invitation rejected.'));
    }
}