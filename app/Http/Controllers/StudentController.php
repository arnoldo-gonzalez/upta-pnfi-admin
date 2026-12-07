<?php

namespace App\Http\Controllers;

use App\Models\ProjectStudent;
use App\Models\User;
use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Notifications\AccountStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StudentController extends Controller
{
    /**
     * Muestra el listado de estudiantes (filtrado por rol).
     */
    public function index()
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = auth()->user();
        
        $query = User::role('estudiante')
            ->with([
                'status',
                'enrollments' => function($query) {
                    $query->where('activo', true)->with('section.trayecto');
                }
            ]);

        // Si es docente, solo ve a los estudiantes de sus secciones activas
        if ($currentUser->hasRole('docente')) {
            $query->whereHas('enrollments', function($q) use ($currentUser) {
                $q->where('activo', true)
                  ->whereHas('section.activeTeacher', function($sub) use ($currentUser) {
                      $sub->where('usuarios.id', $currentUser->id);
                  });
            });
        }

        $students = $query->orderBy('nombre', 'asc')->paginate(15);

        return view('students.index', compact('students'));
    }

    // --- ACCIONES INDIVIDUALES ---

    public function approve(User $student)
    {
        $this->authorizeStudent($student, allowAdvisor: true);

        if ($student->estado_id !== UserStatus::PENDING->value) {
            return back()->with('error', __('Only pending students can be approved.'));
        }

        $student->update(['estado_id' => UserStatus::ACTIVE->value]);

        AuditLog::record('approve_student', 'Aprobó la cuenta del estudiante: ' . $student->nombre);

        $student->notify(new AccountStatusChanged(
            'Cuenta aprobada',
            'Tu cuenta fue aprobada. Ya puedes iniciar sesión en el sistema.'
        ));

        return back()->with('success', __('The student :name has been successfully approved.', ['nombre' => $student->nombre]));
    }

    public function reject(User $student)
    {
        $this->authorizeStudent($student, allowAdvisor: true);

        if ($student->estado_id !== UserStatus::PENDING->value) {
            return back()->with('error', __('Only pending students can be rejected.'));
        }

        $student->update(['estado_id' => UserStatus::REJECTED->value]);

        AuditLog::record('reject_student', 'Rechazó la cuenta del estudiante: ' . $student->nombre);

        $student->notify(new AccountStatusChanged(
            'Cuenta rechazada',
            'Tu solicitud de registro fue rechazada. Contacta a la coordinación para más información.'
        ));

        return back()->with('success', __('The student :name has been successfully rejected.', ['nombre' => $student->nombre]));
    }

    public function edit(User $student)
    {
        $this->authorizeStudent($student);

        return view('students.edit', compact('student'));
    }

    public function update(Request $request, User $student)
    {
        $this->authorizeStudent($student);

        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('usuarios')->ignore($student->id)],
            'cedula' => ['required', 'numeric', 'digits_between:6,9', Rule::unique('usuarios')->ignore($student->id)],
            'telefono' => ['required', 'numeric', 'digits_between:10,11'],
            'estado_id' => [
                'required',
                Rule::in([
                    UserStatus::PENDING->value,
                    UserStatus::ACTIVE->value,
                    UserStatus::REJECTED->value,
                ]),
            ],
            'password' => ['nullable', 'string', Password::defaults()],
        ]);

        $student->update([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'cedula' => $request->cedula,
            'telefono' => $request->telefono,
            'estado_id' => $request->estado_id,
        ]);

        if ($request->filled('password')) {
            $student->update(['password' => Hash::make($request->password)]);
        }

        AuditLog::record('update_student', 'Editó la cuenta del estudiante: ' . $student->nombre);

        return redirect()->route('students.index')->with('success', __('Student updated successfully.'));
    }

    public function destroy(User $student)
    {
        $this->authorizeStudent($student);

        if (ProjectStudent::whereHas('enrollment', function ($query) use ($student) {
            $query->where('usuario_id', $student->id);
        })->exists()) {
            return back()->with('error', __('This student belongs to a project and cannot be deleted. Deactivate the account instead.'));
        }

        $student->delete();

        AuditLog::record('delete_student', 'Eliminó la cuenta del estudiante: ' . $student->nombre);

        return redirect()->route('students.index')->with('success', __('Student deleted successfully.'));
    }

    /**
     * Método de seguridad reutilizable.
     * Verifica si el usuario actual tiene permiso para gestionar a este estudiante.
     */
    private function authorizeStudent(User $student, bool $allowAdvisor = false)
    {
        /** @var \App\Models\User $currentUser */
        $currentUser = auth()->user();

        // El route-model-binding acepta cualquier User: el objetivo debe ser estudiante.
        abort_unless($student->hasRole('estudiante'), 404);

        // Admin y coordinador tienen vía libre sobre estudiantes.
        if ($currentUser->hasAnyRole(['admin', 'coordinador'])) {
            return;
        }

        // El asesor puede aprobar/rechazar, pero no editar datos ni borrar cuentas.
        if ($allowAdvisor && $currentUser->hasRole('docente')) {
            $hasAccess = $student->enrollments()
                ->where('activo', true)
                ->whereHas('section.activeTeacher', function ($q) use ($currentUser) {
                    $q->where('usuarios.id', $currentUser->id);
                })->exists();

            if ($hasAccess) {
                return;
            }
        }

        abort(403, 'No tienes permiso para gestionar a este estudiante.');
    }
}