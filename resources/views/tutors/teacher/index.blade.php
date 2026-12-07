@use('App\Enums\UserStatus')

<x-app-layout>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        
        <!-- Barra de Capacidad -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 bg-white p-4 rounded-lg shadow-sm border border-gray-200">
            <div class="mb-4 md:mb-0">
                <x-heading level="h1" class="mb-0">{{ 'Panel de Tutorías' }}</x-heading>
                <p class="text-sm text-gray-500 mt-1">
                    {{ 'Capacidad actual:' }} <strong>{{ auth()->user()->maximo_proyectos_tutorados - auth()->user()->availableTutorSlots() }} / {{ auth()->user()->maximo_proyectos_tutorados }}</strong>
                </p>
            </div>
            
            <span class="text-xs text-gray-500">
                {{ 'La coordinación administra tu capacidad de tutorías.' }}
            </span>
        </div>

        <!-- ========================================== -->
        <!-- SECCIÓN 1: SOLICITUDES PENDIENTES -->
        <!-- ========================================== -->
        <h2 class="text-xl font-bold text-gray-800 mb-4">{{ 'Solicitudes Pendientes' }}</h2>
        <div class="grid grid-cols-1 gap-6 mb-10">
            @forelse($requests as $project)
                <div class="bg-white shadow-md rounded-lg border border-gray-200 p-6 flex flex-col md:flex-row justify-between items-start md:items-center">
                    <div class="mb-4 md:mb-0">
                        <h3 class="text-xl font-bold text-upta-900">{{ $project->titulo }}</h3>
                        <p class="text-sm text-gray-600">{{ $project->section->nombre }} - {{ $project->section->trayecto->nombre }}</p>
                        
                        <div class="mt-3">
                            <p class="text-xs font-bold text-gray-500 uppercase">{{ 'Miembros del Equipo' }}</p>
                            <ul class="flex flex-wrap gap-2 mt-1">
                                @foreach($project->students as $student)
                                    <li class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $student->enrollment->student->nombre }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    
                    <div class="flex space-x-3 w-full md:w-auto">
                        <form action="{{ route('tutors.reject', $project) }}" method="POST" class="flex-1 md:flex-none">
                            @csrf
                            <button type="submit" class="w-full bg-red-50 text-red-600 border border-red-200 px-4 py-2 rounded-md font-semibold hover:bg-red-100 transition">
                                {{ 'Rechazar' }}
                            </button>
                        </form>
                        <form action="{{ route('tutors.accept', $project) }}" method="POST" class="flex-1 md:flex-none">
                            @csrf
                            <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-green-700 transition shadow-sm">
                                {{ 'Aceptar' }}
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center bg-white p-8 rounded-lg shadow-sm border border-gray-200">
                    <p class="text-gray-500">{{ 'No tienes solicitudes de tutoría pendientes.' }}</p>
                </div>
            @endforelse
            @if($requests->hasPages())
                <div class="mt-4">{{ $requests->links() }}</div>
            @endif
        </div>

        <!-- ========================================== -->
        <!-- SECCIÓN 2: MIS PROYECTOS EN TUTORÍA (EVALUACIÓN) -->
        <!-- ========================================== -->
        <h2 class="text-xl font-bold text-gray-800 mb-4">{{ 'Mis Proyectos en Tutoría' }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @forelse($activeProjects as $project)
                <div class="bg-white shadow-md rounded-lg border border-gray-200 p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-lg font-bold text-upta-900">{{ $project->titulo }}</h3>
                            
                            <!-- Etiqueta de Estado de Evaluación -->
                            @if($project->estado_evaluacion_tutor_id === UserStatus::PENDING->value)
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-[10px] font-bold uppercase">{{ 'Evaluación Pendiente' }}</span>
                            @elseif($project->estado_evaluacion_tutor_id === UserStatus::ACTIVE->value)
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-[10px] font-bold uppercase">{{ 'Aprobado' }}</span>
                            @elseif($project->estado_evaluacion_tutor_id === UserStatus::REJECTED->value)
                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-[10px] font-bold uppercase">{{ 'Rechazado' }}</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-600 mb-4">{{ $project->section->nombre }} - {{ $project->section->trayecto->nombre }}</p>
                        
                        <!-- Si ya fue evaluado, mostrar notas -->
                        @if($project->estado_evaluacion_tutor_id !== UserStatus::PENDING->value)
                            <div class="bg-gray-50 rounded p-3 mb-4 text-sm border border-gray-100">
                                <div class="flex justify-between mb-1">
                                    <span class="text-gray-600">{{ 'Informe escrito' }}:</span>
                                    <span class="font-bold">{{ $project->nota_escrita }}%</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">{{ 'Desarrollo técnico' }}:</span>
                                    <span class="font-bold">{{ $project->nota_tecnica }}%</span>
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Botón de Evaluación -->
                    <div class="mt-4 pt-4 border-t border-gray-100">
                        @if($project->estado_id === UserStatus::ACTIVE->value && $project->estado_evaluacion_tutor_id === UserStatus::PENDING->value)
                            <a href="{{ route('tutor-evaluations.create', $project) }}" class="block text-center w-full bg-upta-600 text-white px-4 py-2 rounded-md font-semibold hover:bg-upta-700 transition shadow-sm">
                                {{ 'Evaluar Proyecto' }}
                            </a>
                        @elseif($project->estado_id === UserStatus::READY_FOR_EXPERTS->value)
                            <span class="block text-center w-full bg-purple-50 text-purple-700 px-4 py-2 rounded-md font-semibold border border-purple-200">
                                {{ 'Listo para Jurados' }}
                            </span>
                        @elseif($project->estado_id === UserStatus::NEEDS_CORRECTIONS->value)
                             <span class="block text-center w-full bg-red-50 text-red-700 px-4 py-2 rounded-md font-semibold border border-red-200">
                                {{ 'Devuelto al Estudiante' }}
                            </span>
                        @else
                             <span class="block text-center w-full bg-gray-50 text-gray-500 px-4 py-2 rounded-md font-semibold border border-gray-200">
                                {{ 'Esperando Envío del Estudiante' }}
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-1 md:col-span-2 text-center bg-white p-8 rounded-lg shadow-sm border border-gray-200">
                    <p class="text-gray-500">{{ 'No estás tutorando ningún proyecto actualmente.' }}</p>
                </div>
            @endforelse
        </div>

    </div>
</x-app-layout>