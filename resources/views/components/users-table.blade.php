@use('App\Enums\UserStatus')

@props([
    'users', 
    'roleName' => 'Usuario', 
    'routePrefix', 
    'showApproval' => false,
    'showAcademicInfo' => false
])

@php
    $entityLabel = $routePrefix === 'students' ? 'Estudiante' : 'Docente';
@endphp

<div {{ $attributes->merge(['class' => 'overflow-x-auto']) }}>
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-upta-50">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-upta-900 uppercase tracking-wider">
                    {{ 'Cédula' }}
                </th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-upta-900 uppercase tracking-wider">
                    {{ ['admin' => 'Administrador', 'coordinador' => 'Coordinador', 'docente' => 'Docente', 'estudiante' => 'Estudiante'][$roleName] ?? ucfirst($roleName) }}
                </th>
                @if($showAcademicInfo)
                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-upta-900 uppercase tracking-wider">
                    {{ 'Info Académica' }}
                </th>
                @endif
                <th scope="col" class="px-6 py-3 text-left text-xs font-bold text-upta-900 uppercase tracking-wider">
                    {{ 'Contacto' }}
                </th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-upta-900 uppercase tracking-wider">
                    {{ 'Estado' }}
                </th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-bold text-upta-900 uppercase tracking-wider">
                    {{ 'Acciones' }}
                </th>
            </tr>
        </thead>
        
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($users as $user)
                <tr class="hover:bg-gray-50 transition-colors">
                    
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $user->cedula }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $user->nombre }}</div>
                        <div class="text-sm text-gray-500">{{ $user->email }}</div>
                    </td>

                    @if($showAcademicInfo)
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        @php
                            // Tomamos la primera inscripción
                            $enrollment = $user->enrollments->first();
                        @endphp
                        
                        @if($enrollment && $enrollment->section)
                            <div class="text-sm font-medium text-gray-900">
                                {{ $enrollment->section->trayecto->nombre ?? 'Sin Trayecto' }}
                            </div>
                            <div class="text-xs text-gray-500">
                                {{ $enrollment->section->nombre }} 
                                <span class="text-gray-400">|</span> 
                                {{ $enrollment->section->periodo }}
                            </div>
                        @else
                            <span class="text-gray-400 italic text-xs">{{ 'Sin inscripción activa' }}</span>
                        @endif
                    </td>
                    @endif

                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $user->telefono }}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @if($user->estado_id === UserStatus::PENDING->value)
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                {{ 'Pendiente' }}
                            </span>
                        @elseif($user->estado_id === UserStatus::ACTIVE->value)
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                {{ 'Activo' }}
                            </span>
                        @else
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                {{ 'Rechazado' }}
                            </span>
                        @endif
                    </td>

                    <!-- Botones de Acción Dinámicos -->
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        @if($showApproval && $user->estado_id === UserStatus::PENDING->value)
                            <!-- Botones de Aprobar/Rechazar (Solo para estudiantes pendientes) -->
                            <div class="flex items-center justify-center space-x-2">
                                <!-- Aprobar -->
                                <form action="{{ route($routePrefix . '.approve', $user->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-md text-xs font-bold transition-colors shadow-sm">
                                        {{ 'Aprobar' }}
                                    </button>
                                </form>

                                <!-- Rechazar -->
                                <form action="{{ route($routePrefix . '.reject', $user->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-md text-xs font-bold transition-colors shadow-sm">
                                        {{ 'Rechazar' }}
                                    </button>
                                </form>
                            </div>
                        @else
                            <!-- Botones de Editar y Eliminar -->
                            <div class="flex items-center justify-center space-x-3">
                                <!-- Editar -->
                                <a href="{{ route($routePrefix . '.edit', $user->id) }}" class="text-upta-600 hover:text-upta-900 transition-colors" title="{{ 'Editar' }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>

                                <x-confirm-delete 
                                    :action="route($routePrefix . '.destroy', $user->id)" 
                                    :title="'Eliminar' . ' ' . $entityLabel"
                                    :message="'¿Seguro que deseas eliminar este registro? Esta acción no se puede deshacer.'"
                                />
                            </div>
                        @endif
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="{{ $showAcademicInfo ? 6 : 5 }}" class="px-6 py-10 text-center text-gray-500">
                        <p class="text-sm font-medium">{{ 'No se encontraron registros para este rol.' }}</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($users->hasPages())
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
            {{ $users->links() }}
        </div>
    @endif
</div>