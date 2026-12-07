<?php

namespace App\Http\Controllers;

use App\Enums\TutorRequestStatus;
use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\Project;
use App\Models\ProjectDocument;
use App\Models\ProjectEvaluation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = User::role('docente')->orderBy('nombre')->paginate(10);
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function edit(User $teacher)
    {
        $this->ensureIsTeacher($teacher);

        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, User $teacher)
    {
        $this->ensureIsTeacher($teacher);

        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('usuarios')->ignore($teacher->id)],
            'cedula' => ['required', 'numeric', 'digits_between:6,9', Rule::unique('usuarios')->ignore($teacher->id)],
            'telefono' => ['required', 'numeric', 'digits_between:10,11'],
            'especialidad' => ['nullable', 'string', 'max:255'],
            'disponibilidad' => ['nullable', 'string', 'max:255'],
            'disponible_jurado' => ['sometimes', 'boolean'],
            'maximo_proyectos_tutorados' => ['required', 'integer', 'min:1'],
            'estado_id' => ['required', Rule::in([UserStatus::ACTIVE->value, UserStatus::REJECTED->value])],
            'password' => ['nullable', 'string', Password::defaults()],
        ]);

        $teacher->update([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'cedula' => $request->cedula,
            'maximo_proyectos_tutorados' => $request->maximo_proyectos_tutorados,
            'telefono' => $request->telefono,
            'especialidad' => $request->especialidad,
            'disponibilidad' => $request->disponibilidad,
            'disponible_jurado' => $request->boolean('disponible_jurado'),
            'estado_id' => $request->estado_id,
        ]);

        // Si el coordinador escribió una nueva contraseña, la actualizamos
        if ($request->filled('password')) {
            $teacher->update([
                'password' => Hash::make($request->password),
            ]);
        }

        AuditLog::record('update_teacher', 'Editó la cuenta del docente: ' . $teacher->nombre);

        return redirect()->route('teachers.index')
                         ->with('success', __('Teacher updated successfully.'));
    }

    public function destroy(User $teacher)
    {
        $this->ensureIsTeacher($teacher);

        if ((int) $teacher->id === (int) auth()->id()) {
            return back()->with('error', __('You cannot delete your own account.'));
        }

        // No borrar docentes con historial académico: la cascada eliminaría
        // evaluaciones y documentos. Se recomienda desactivar la cuenta.
        $hasHistory = ProjectEvaluation::where('usuario_id', $teacher->id)->exists()
            || ProjectDocument::where('usuario_id', $teacher->id)->exists()
            || Project::where('tutor_id', $teacher->id)->exists();

        if ($hasHistory) {
            return back()->with('error', __('This teacher has academic history. Deactivate the account instead of deleting it.'));
        }

        $teacherName = $teacher->nombre;

        DB::transaction(function () use ($teacher) {
            // No dejar proyectos con estado "aceptado" apuntando a un tutor borrado.
            Project::where('tutor_id', $teacher->id)->update([
                'tutor_id' => null,
                'estado_solicitud_tutor_id' => TutorRequestStatus::REJECTED->value,
            ]);

            $teacher->delete();
        });

        AuditLog::record('delete_teacher', 'Eliminó la cuenta del docente: ' . $teacherName);

        return redirect()->route('teachers.index')
                         ->with('success', __('Teacher deleted successfully.'));
    }

    private function ensureIsTeacher(User $teacher): void
    {
        abort_unless($teacher->hasRole('docente'), 404);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'cedula' => ['required', 'numeric', 'digits_between:6,9', 'unique:users,cedula'],
            'telefono' => ['required', 'numeric', 'digits_between:10,11'],
            'especialidad' => ['nullable', 'string', 'max:255'],
            'disponibilidad' => ['nullable', 'string', 'max:255'],
            'disponible_jurado' => ['sometimes', 'boolean'],
            'maximo_proyectos_tutorados' => ['required', 'integer', 'min:1'],
            'password' => ['required', 'string', Password::defaults()],
        ]);

        $teacher = User::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'cedula' => $request->cedula,
            'telefono' => $request->telefono,
            'especialidad' => $request->especialidad,
            'disponibilidad' => $request->disponibilidad,
            'disponible_jurado' => $request->boolean('disponible_jurado', true),
            'password' => Hash::make($request->password),
            'maximo_proyectos_tutorados' => $request->maximo_proyectos_tutorados,
            'estado_id' => UserStatus::ACTIVE->value,
        ]);

        // 2. Le asignamos el rol de sistema de Spatie
        $teacher->assignRole('docente');

        AuditLog::record('create_teacher', 'Creó la cuenta del docente: ' . $teacher->nombre);

        return redirect()->route('teachers.index')
                         ->with('success', __('Teacher created successfully.'));
    }
}