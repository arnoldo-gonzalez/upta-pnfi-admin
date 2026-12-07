<?php

namespace App\Http\Controllers;

use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\Section;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['roles', 'status'])
            ->orderBy('nombre')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $this->validateUser($request);
        $role = $validated['role'];

        if ($role === 'estudiante' && empty($validated['seccion_id'])) {
            return back()->withInput()->withErrors(['seccion_id' => __('Debes seleccionar una sección para el estudiante.')]);
        }

        DB::transaction(function () use ($validated, $role, $request) {
            $user = User::create([
                'nombre' => $validated['nombre'],
                'email' => $validated['email'],
                'cedula' => $validated['cedula'],
                'telefono' => $validated['telefono'],
                'especialidad' => $role === 'docente' ? ($validated['especialidad'] ?? null) : null,
                'disponibilidad' => $role === 'docente' ? ($validated['disponibilidad'] ?? null) : null,
                'disponible_jurado' => $role === 'docente' ? $request->boolean('disponible_jurado', true) : false,
                'password' => Hash::make($validated['password']),
                'estado_id' => $validated['estado_id'],
                'maximo_proyectos_tutorados' => $role === 'docente' ? ($validated['maximo_proyectos_tutorados'] ?? 5) : 0,
            ]);

            $user->assignRole($role);

            if ($role === 'estudiante') {
                Enrollment::create([
                    'usuario_id' => $user->id,
                    'seccion_id' => $validated['seccion_id'],
                    'activo' => true,
                ]);
            }

            AuditLog::record('create_user', 'Creó el usuario ' . $user->email . ' con rol ' . $role . '.');
        });

        return redirect()->route('admin.users.index')->with('success', __('Usuario creado correctamente.'));
    }

    public function edit(User $user)
    {
        $user->load('roles', 'enrollments.section');

        return view('admin.users.edit', array_merge($this->formData(), compact('user')));
    }

    public function update(Request $request, User $user)
    {
        $validated = $this->validateUser($request, $user);
        $role = $validated['role'];

        if ((int) $user->id === (int) auth()->id()) {
            if ($role !== 'admin' || (int) $validated['estado_id'] !== UserStatus::ACTIVE->value) {
                return back()->withInput()->withErrors([
                    'role' => __('No puedes quitarte tu propio rol de administrador ni desactivar tu cuenta.'),
                ]);
            }
        }

        $hasEnrollment = $user->enrollments()->where('activo', true)->exists();

        if ($role === 'estudiante' && ! $hasEnrollment && empty($validated['seccion_id'])) {
            return back()->withInput()->withErrors(['seccion_id' => __('Debes seleccionar una sección para el estudiante.')]);
        }

        DB::transaction(function () use ($validated, $role, $user, $hasEnrollment, $request) {
            $user->update([
                'nombre' => $validated['nombre'],
                'email' => $validated['email'],
                'cedula' => $validated['cedula'],
                'telefono' => $validated['telefono'],
                'especialidad' => $role === 'docente' ? ($validated['especialidad'] ?? null) : null,
                'disponibilidad' => $role === 'docente' ? ($validated['disponibilidad'] ?? null) : null,
                'disponible_jurado' => $role === 'docente' ? $request->boolean('disponible_jurado', true) : false,
                'estado_id' => $validated['estado_id'],
                'maximo_proyectos_tutorados' => $role === 'docente'
                    ? ($validated['maximo_proyectos_tutorados'] ?? $user->maximo_proyectos_tutorados ?? 5)
                    : $user->maximo_proyectos_tutorados,
            ]);

            if (! empty($validated['password'])) {
                $user->update(['password' => Hash::make($validated['password'])]);
            }

            $user->syncRoles([$role]);

            if ($role === 'estudiante' && ! $hasEnrollment) {
                Enrollment::create([
                    'usuario_id' => $user->id,
                    'seccion_id' => $validated['seccion_id'],
                    'activo' => true,
                ]);
            }

            AuditLog::record('update_user', 'Editó el usuario ' . $user->email . ' (rol ' . $role . ').');
        });

        return redirect()->route('admin.users.index')->with('success', __('Usuario actualizado correctamente.'));
    }

    private function formData(): array
    {
        return [
            'roles' => Role::orderBy('name')->pluck('name'),
            'sections' => Section::with('trayecto')->where('activo', true)->orderBy('nombre')->get(),
        ];
    }

    private function validateUser(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('usuarios', 'email')->ignore($user?->id),
            ],
            'cedula' => [
                'required',
                'numeric',
                'digits_between:6,9',
                Rule::unique('usuarios', 'cedula')->ignore($user?->id),
            ],
            'telefono' => ['required', 'numeric', 'digits_between:10,11'],
            'especialidad' => ['nullable', 'string', 'max:255'],
            'disponibilidad' => ['nullable', 'string', 'max:255'],
            'disponible_jurado' => ['sometimes', 'boolean'],
            'role' => ['required', Rule::in(['admin', 'coordinador', 'docente', 'estudiante'])],
            'estado_id' => ['required', Rule::in([
                UserStatus::PENDING->value,
                UserStatus::ACTIVE->value,
                UserStatus::REJECTED->value,
            ])],
            'password' => [$user ? 'nullable' : 'required', 'string', Password::defaults()],
            'seccion_id' => ['nullable', 'exists:secciones,id'],
            'maximo_proyectos_tutorados' => ['nullable', 'integer', 'min:1'],
        ]);
    }
}
