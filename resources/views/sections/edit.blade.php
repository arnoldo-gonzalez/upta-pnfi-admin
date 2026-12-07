<x-app-layout>
    <div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
        
        <div class="mb-6 flex items-center space-x-4">
            <a href="{{ route('sections.index') }}" class="text-gray-500 hover:text-upta-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <x-heading level="h1" class="mb-0">{{ 'Editar Sección' }}</x-heading>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6 border border-gray-200">
            <form action="{{ route('sections.update', $section) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nombre -->
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">{{ 'Nombre de la Sección' }}</label>
                    <input type="text" name="nombre" id="name" value="{{ old('nombre', $section->nombre) }}" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                    @error('nombre')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Estudiantes por grupo -->
                <div class="mb-4">
                    <label for="maximo_equipo" class="block text-sm font-medium text-gray-700">{{ 'Máximo de estudiantes por grupo.' }}</label>
                    <input type="numero" name="maximo_equipo" id="maximo_equipo" value="{{ old('maximo_equipo', $section->maximo_equipo) }}" 
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                    @error('maximo_equipo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Trayecto -->
                <div class="mb-6">
                    <label for="trayecto_id" class="block text-sm font-medium text-gray-700">{{ 'Trayecto' }}</label>
                    <select name="trayecto_id" id="trayecto_id" 
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                        <option value="">{{ 'Seleccione un Trayecto' }}</option>
                        @foreach ($trayectos as $trayecto)
                            <option value="{{ $trayecto->id }}" {{ old('trayecto_id', $section->trayecto_id) == $trayecto->id ? 'selected' : '' }}>
                                {{ $trayecto->nombre }}
                            </option>
                        @endforeach
                    </select>
                    @error('trayecto_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Periodo -->
                <div class="mb-4">
                    <label for="periodo" class="block text-sm font-medium text-gray-700">{{ 'Periodo' }}</label>
                    <input type="text" name="periodo" id="periodo" value="{{ old('periodo', $section->periodo) }}"
                           placeholder="2026-2027"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                    @error('periodo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Activa -->
                <div class="mb-6">
                    <label for="activo" class="inline-flex items-center">
                        <input type="checkbox" name="activo" id="activo" value="1"
                               {{ old('activo', $section->activo) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-upta-600 shadow-sm focus:ring-upta-500">
                        <span class="ms-2 text-sm text-gray-700">{{ 'Sección activa' }}</span>
                    </label>
                </div>

                <!-- Asesor -->
                <div class="mb-6">
                    <label for="teacher_id" class="block text-sm font-medium text-gray-700">{{ 'Asesor (Docente)' }}</label>
                    <select name="teacher_id" id="teacher_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500">
                        <option value="">{{ 'Seleccione un Asesor' }}</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ $activeTeacherId == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->nombre }} (CI: {{ $teacher->cedula }})
                            </option>
                        @endforeach
                    </select>
                    @error('teacher_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-upta-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-upta-700 transition shadow-sm">
                        {{ 'Actualizar Sección' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>