@php
    $selectedRoles = old('visible_para_roles', $event->visible_para_roles ?? []);
    $roleLinks = old('enlaces_roles', $event->enlaces_roles ?? []);
@endphp

<x-app-layout>
    <div class="max-w-3xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center space-x-4">
            <a href="{{ route('events.index') }}" class="text-gray-500 hover:text-upta-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <x-heading level="h1" class="mb-0">{{ 'Editar evento académico' }}</x-heading>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6 border border-gray-200">
            <form action="{{ route('events.update', $event) }}" method="POST">
                @csrf
                @method('PUT')

                @if($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                        <ul class="list-disc pl-5 text-sm space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Título del Evento' }}</label>
                        <input type="text" name="titulo" value="{{ old('titulo', $event->titulo) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Tipo de Evento' }}</label>
                        <select name="tipo_evento_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                            @foreach($eventTypes as $type)
                                <option value="{{ $type->id }}" {{ old('tipo_evento_id', $event->type_evento_id) == $type->id ? 'selected' : '' }}>{{ $type->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Fecha y Hora' }}</label>
                        <input type="datetime-local" name="fecha_inicio"
                               value="{{ old('fecha_inicio', $event->fecha_inicio?->format('Y-m-d\TH:i')) }}"
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">{{ 'Ubicación / Enlace' }}</label>
                        <input type="text" name="ubicacion" value="{{ old('ubicacion', $event->ubicacion) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">{{ 'Proyecto (opcional)' }}</label>
                    <select name="proyecto_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500">
                        <option value="">{{ 'Sin proyecto (evento general)' }}</option>
                        @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ old('proyecto_id', $event->proyecto_id) == $project->id ? 'selected' : '' }}>{{ $project->titulo }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">{{ 'Descripción (opcional)' }}</label>
                    <textarea name="descripcion" rows="2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500">{{ old('descripcion', $event->descripcion) }}</textarea>
                </div>

                <div class="mb-6 border-t border-gray-100 pt-4" x-data="{ selectedRoles: @js(array_values($selectedRoles)) }">
                    <label class="block text-sm font-bold text-gray-800 mb-2">{{ 'Visibilidad y Enlaces' }}</label>
                    <p class="text-xs text-gray-500 mb-3">{{ 'Selecciona quién puede ver este evento. Opcionalmente, puedes enlazarlos a un módulo específico.' }}</p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($roles as $role)
                            <div class="bg-gray-50 p-3 rounded border border-gray-200">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="visible_para_roles[]" value="{{ $role }}"
                                           x-model="selectedRoles"
                                           {{ in_array($role, $selectedRoles) ? 'checked' : '' }}
                                           class="rounded border-gray-300 text-upta-600 shadow-sm focus:ring-upta-500">
                                    <span class="ml-2 text-sm font-medium text-gray-700 capitalize">{{ ['admin' => 'Administrador', 'coordinador' => 'Coordinador', 'docente' => 'Docente', 'estudiante' => 'Estudiante'][$role] ?? ucfirst($role) }}</span>
                                </label>

                                <div x-show="selectedRoles.includes('{{ $role }}')" class="mt-2" style="display: none;">
                                    <select name="enlaces_roles[{{ $role }}]" class="w-full text-xs rounded border-gray-300 focus:border-upta-500 focus:ring-upta-500">
                                        <option value="">{{ 'Sin enlace (Solo informativo)' }}</option>
                                        @foreach($availableRoutes[$role] as $routeName => $routeLabel)
                                            <option value="{{ $routeName }}" {{ ($roleLinks[$role] ?? '') === $routeName ? 'selected' : '' }}>{{ $routeLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-upta-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-upta-700 transition shadow-sm">
                        {{ 'Actualizar evento' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
