<x-app-layout>
    <div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center space-x-4">
            <a href="{{ route('admin.users.index') }}" class="text-gray-500 hover:text-upta-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <x-heading level="h1" class="mb-0">{{ 'Editar usuario' }}</x-heading>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6 border border-gray-200">
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                @if($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                        <ul class="list-disc pl-5 text-sm space-y-1">
                            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Nombre' }}</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $user->nombre) }}" class="mt-1 block w-full rounded-md border-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Correo' }}</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="mt-1 block w-full rounded-md border-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Cédula' }}</label>
                        <input type="numero" name="cedula" value="{{ old('cedula', $user->cedula) }}" class="mt-1 block w-full rounded-md border-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Teléfono' }}</label>
                        <input type="numero" name="telefono" value="{{ old('telefono', $user->telefono) }}" class="mt-1 block w-full rounded-md border-gray-300" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Rol' }}</label>
                        <select name="role" class="mt-1 block w-full rounded-md border-gray-300" required>
                            @foreach($roles as $role)
                                <option value="{{ $role }}" {{ old('role', $user->roles->first()?->name) === $role ? 'selected' : '' }}>{{ ucfirst($role) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Estado' }}</label>
                        <select name="estado_id" class="mt-1 block w-full rounded-md border-gray-300" required>
                            <option value="{{ \App\Enums\UserStatus::ACTIVE->value }}" {{ old('estado_id', $user->estado_id) == \App\Enums\UserStatus::ACTIVE->value ? 'selected' : '' }}>{{ 'Activo' }}</option>
                            <option value="{{ \App\Enums\UserStatus::PENDING->value }}" {{ old('estado_id', $user->estado_id) == \App\Enums\UserStatus::PENDING->value ? 'selected' : '' }}>{{ 'Pendiente' }}</option>
                            <option value="{{ \App\Enums\UserStatus::REJECTED->value }}" {{ old('estado_id', $user->estado_id) == \App\Enums\UserStatus::REJECTED->value ? 'selected' : '' }}>{{ 'Inactivo' }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Nueva contraseña (opcional)' }}</label>
                        <input type="password" name="password" class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Máximo de tutorías (docente)' }}</label>
                        <input type="numero" name="maximo_proyectos_tutorados" value="{{ old('maximo_proyectos_tutorados', $user->maximo_proyectos_tutorados ?? 5) }}" min="1" class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Especialidad (docente)' }}</label>
                        <input type="text" name="especialidad" value="{{ old('especialidad', $user->especialidad) }}" class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Disponibilidad horaria (docente)' }}</label>
                        <input type="text" name="disponibilidad" value="{{ old('disponibilidad', $user->disponibilidad) }}" class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                </div>

                <div class="mb-6">
                    <input type="hidden" name="disponible_jurado" value="0">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="disponible_jurado" value="1" class="rounded border-gray-300 text-upta-600 shadow-sm focus:ring-upta-500" {{ old('disponible_jurado', $user->disponible_jurado) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-700">{{ 'Disponible para actuar como jurado' }}</span>
                    </label>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">{{ 'Sección (solo estudiantes nuevos)' }}</label>
                    <select name="seccion_id" class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="">{{ 'Selecciona una sección' }}</option>
                        @foreach($sections as $section)
                            <option value="{{ $section->id }}" {{ old('seccion_id') == $section->id ? 'selected' : '' }}>
                                {{ $section->nombre }} - {{ $section->trayecto->nombre }} ({{ $section->periodo }})
                            </option>
                        @endforeach
                    </select>
                    @php $activeEnrollment = $user->enrollments->firstWhere('activo', true); @endphp
                    @if($activeEnrollment)
                        <p class="text-xs text-gray-500 mt-1">{{ 'Inscripción actual:' }} {{ $activeEnrollment->section->nombre }} ({{ $activeEnrollment->section->periodo }})</p>
                    @endif
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-upta-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-upta-700">{{ 'Actualizar usuario' }}</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
