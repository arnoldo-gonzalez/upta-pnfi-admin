<x-app-layout>
    <div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
        
        <div class="mb-6 flex items-center space-x-4">
            <a href="{{ route('teachers.index') }}" class="text-gray-500 hover:text-upta-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <x-heading level="h1" class="mb-0">{{ 'Editar Docente' }}</x-heading>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6 border border-gray-200">
            <form action="{{ route('teachers.update', $teacher) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <!-- Nombre -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Nombre completo' }}</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $teacher->nombre) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                        @error('nombre') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <!-- Correo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Correo electrónico' }}</label>
                        <input type="email" name="email" value="{{ old('email', $teacher->email) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                        @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <!-- Cédula -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Cédula' }}</label>
                        <input type="numero" name="cedula" value="{{ old('cedula', $teacher->cedula) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                        @error('cedula') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <!-- Teléfono -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Teléfono' }}</label>
                        <input type="numero" name="telefono" value="{{ old('telefono', $teacher->telefono) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                        @error('telefono') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <!-- Especialidad -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Especialidad' }}</label>
                        <input type="text" name="especialidad" value="{{ old('especialidad', $teacher->especialidad) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500">
                        @error('especialidad') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <!-- Disponibilidad -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Disponibilidad horaria' }}</label>
                        <input type="text" name="disponibilidad" value="{{ old('disponibilidad', $teacher->disponibilidad) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500">
                        @error('disponibilidad') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <input type="hidden" name="disponible_jurado" value="0">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="disponible_jurado" value="1" class="rounded border-gray-300 text-upta-600 shadow-sm focus:ring-upta-500" {{ old('disponible_jurado', $teacher->disponible_jurado) ? 'checked' : '' }}>
                        <span class="ml-2 text-sm text-gray-700">{{ 'Disponible para actuar como jurado' }}</span>
                    </label>
                </div>

                <!-- Estado -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">{{ 'Estado' }}</label>
                    <select name="estado_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                        <option value="{{ \App\Enums\UserStatus::ACTIVE->value }}" {{ old('estado_id', $teacher->estado_id) == \App\Enums\UserStatus::ACTIVE->value ? 'selected' : '' }}>{{ 'Activo' }}</option>
                        <option value="{{ \App\Enums\UserStatus::REJECTED->value }}" {{ old('estado_id', $teacher->estado_id) == \App\Enums\UserStatus::REJECTED->value ? 'selected' : '' }}>{{ 'Inactivo' }}</option>
                    </select>
                    @error('estado_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Contraseña -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">{{ 'Nueva Contraseña (Opcional)' }}</label>
                    <input type="password" name="password" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500">
                    @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    <p class="text-xs text-gray-500 mt-1">{{ 'Deje en blanco si no desea cambiar la contraseña actual.' }}</p>
                </div>
                
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">{{ 'Máximo de Proyectos Tutorados' }}</label>
                    <input type="numero" name="maximo_proyectos_tutorados" value="{{ old('maximo_proyectos_tutorados', $teacher->maximo_proyectos_tutorados) }}" min="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                    @error('maximo_proyectos_tutorados') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-upta-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-upta-700 transition shadow-sm">
                        {{ 'Actualizar Docente' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>