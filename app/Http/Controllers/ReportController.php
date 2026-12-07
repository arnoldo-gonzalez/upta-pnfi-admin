<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Project;
use App\Models\User;
use App\Enums\UserStatus;
use App\Enums\TutorRequestStatus;
use App\Models\ProjectStudent;

class ReportController extends Controller
{
    public function print(string $report)
    {
        $validReports = ['protocols', 'tutorships', 'students', 'teachers'];

        if (!in_array($report, $validReports)) {
            abort(404, 'Report not found');
        }

        AuditLog::record('generate_report', 'Generó el reporte: ' . $report . '.');

        return match($report) {
            'protocols' => $this->printProtocols(),
            'tutorships' => $this->printTutorships(),
            'students' => $this->printStudents(),
            'teachers' => $this->printTeachers(),
        };
    }

    private function printTeachers()
    {
        $user = auth()->user();
        
        // Seguridad: Solo coordinadores y admins pueden imprimir la lista global de docentes
        if (!$user->hasAnyRole(['admin', 'coordinador'])) {
            abort(403, 'No tienes permiso para acceder a este reporte.');
        }

        $teachers = User::role('docente')
            ->with('status')
            ->orderBy('nombre')
            ->get();

        return view('reports.print', [
            'titulo' => 'Teachers Report',
            'data' => $teachers,
            'view' => 'reports.tables.teachers'
        ]);
    }

    private function printProtocols()
    {
        $user = auth()->user();
        $query = Project::with(['section.trayecto', 'investigationLine', 'status', 'students.enrollment.student'])
        ->where('estado_id', '!=', UserStatus::DRAFT->value);

        if ($user->hasRole('estudiante')) {
            $enrollment = $user->enrollments()->where('activo', true)->first();
            
            if (!$enrollment) {
                $query->where('id', 0);
            } else {
                $projectIds = ProjectStudent::where('inscripcion_id', $enrollment->id)->pluck('proyecto_id');
                $query->whereIn('id', $projectIds);
            }

        } elseif ($user->hasRole('docente')) {
            $query->where(function($q) use ($user) {
                $q->whereHas('evaluations', function($sub) use ($user) {
                    $sub->where('usuario_id', $user->id);
                })->orWhere('tutor_id', $user->id);
            });
        }

        return view('reports.print', [
            'titulo' => 'Protocols Report',
            'data' => $query->orderBy('updated_at', 'desc')->get(),
            'view' => 'reports.tables.protocols'
        ]);
    }

    private function printTutorships()
    {
        $user = auth()->user();
        $query = Project::with(['section.trayecto', 'tutor'])
            ->whereNotNull('tutor_id')
        ->where('estado_solicitud_tutor_id', TutorRequestStatus::ACCEPTED->value);

        if ($user->hasRole('estudiante')) {
            $enrollment = $user->enrollments()->where('activo', true)->first();
            if (!$enrollment) {
                $query->where('id', 0);
            } else {
                $projectIds = ProjectStudent::where('inscripcion_id', $enrollment->id)->pluck('proyecto_id');
                $query->whereIn('id', $projectIds);
            }
        } elseif ($user->hasRole('docente')) {
            $query->where('tutor_id', $user->id);
        }

        return view('reports.print', [
            'titulo' => 'Tutorships Report',
            'data' => $query->orderBy('updated_at', 'desc')->get(),
            'view' => 'reports.tables.tutorships'
        ]);
    }

    private function printStudents() {
        $user = auth()->user();
        $query = User::role('estudiante')
            ->with(['status', 'enrollments' => function($q) {
                $q->where('activo', true)->with('section.trayecto');
            }]);

        if ($user->hasRole('estudiante')) {
            $query->where('id', $user->id);
        } elseif ($user->hasRole('docente')) {
            $query->whereHas('enrollments', function($q) use ($user) {
                $q->where('activo', true)
                  ->whereHas('section.activeTeacher', function($sub) use ($user) {
                      $sub->where('usuarios.id', $user->id);
                  });
            });
        }

        return view('reports.print', [
            'titulo' => 'Student Report',
            'data' => $query->orderBy('nombre')->get(),
            'view' => 'reports.tables.students'
        ]);
    }
}