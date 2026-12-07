@use('App\Enums\UserStatus')
@use('App\Enums\TutorRequestStatus')
@use('App\Models\ProjectEvaluation')
@use('App\Models\AcademicActivity')

<x-app-layout>
    <div class="max-w-5xl mx-auto py-6 sm:px-6 lg:px-8">

        @if(count($receivedInvitations) > 0)
            <div class="mb-6 bg-yellow-50 border border-yellow-200 shadow-md rounded-lg p-6">
                <h3 class="text-lg font-bold text-yellow-800 mb-4">{{ 'Invitaciones Pendientes' }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($receivedInvitations as $invite)
                        <div class="bg-white p-4 rounded border border-yellow-100 shadow-sm flex flex-col justify-between">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">{{ 'Invitación para unirse a:' }}</p>
                                <p class="text-base font-bold text-gray-900">{{ $invite->project->titulo }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ 'Enviada por:' }} {{ $invite->sender->student->nombre }}</p>
                            </div>
                            <div class="flex space-x-2 mt-4">
                                <form action="{{ route('invitations.accept', $invite) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full bg-green-500 text-white text-sm px-3 py-2 rounded hover:bg-green-600 transition">{{ 'Aceptar' }}</button>
                                </form>
                                <form action="{{ route('invitations.reject', $invite) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full bg-red-500 text-white text-sm px-3 py-2 rounded hover:bg-red-600 transition">{{ 'Rechazar' }}</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        @if (!$project)
            <div class="text-center bg-white p-12 rounded-lg shadow-sm border border-gray-200">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>

                <h3 class="mt-2 text-sm font-medium text-gray-900">{{ 'No se encontró ningún proyecto' }}</h3>

                @if($enrollment->section->activo)
                
                    <p class="mt-1 text-sm text-gray-500">{{ 'Aún no estás registrado en ningún proyecto. Puedes crear uno o esperar una invitación.' }}</p>
                
                    <div class="mt-6">
                        <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2 bg-upta-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-upta-700 focus:outline-none transition ease-in-out duration-150">
                            {{ 'Registrar mi Proyecto' }}
                        </a>
                    </div>

                @else
                    <p class="mt-2 text-sm text-red-500 font-medium">{{ 'El periodo académico está cerrado. No puedes crear nuevos proyectos.' }}</p>
                @endif
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-2 space-y-6">

                    <!-- Info del proyecto -->
                    <div class="bg-white shadow-md rounded-lg border border-gray-200 p-6">
                        <div class="flex justify-between items-start mb-4">
                            <h2 class="text-2xl font-bold text-upta-900">{{ $project->titulo }}</h2>
                            @if($project->estado_id === UserStatus::DRAFT->value)
                                <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-semibold">{{ 'Borrador' }}</span>
                            @elseif($project->estado_id === UserStatus::PENDING->value)
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">{{ 'En Revisión' }}</span>
                            @elseif($project->estado_id === UserStatus::NEEDS_CORRECTIONS->value)
                                <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">{{ 'Requiere Correcciones' }}</span>
                            @elseif($project->estado_id === UserStatus::ACTIVE->value)
                                <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">{{ 'En Fase de Tutoría' }}</span>
                            @elseif($project->estado_id === UserStatus::READY_FOR_EXPERTS->value)
                                <span class="px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-xs font-semibold">{{ 'Listo para Jurados' }}</span>
                            @endif
                        </div>
                        <p class="text-sm text-gray-600 mb-2"><strong>{{ 'Línea:' }}</strong> {{ $project->investigationLine->nombre }}</p>
                        <p class="text-sm text-gray-600"><strong>{{ 'Justificación:' }}</strong> {{ $project->justificacion }}</p>

                        @if($project->estado_evaluacion_tutor_id !== UserStatus::PENDING->value && $project->estado_evaluacion_tutor_id !== null)
                            <div class="mt-6 border-t border-gray-100 pt-4">
                                <p class="text-sm font-bold text-gray-800 mb-3">{{ 'Resultado de evaluación del tutor' }}</p>
                                <div class="flex space-x-4">
                                    <div class="bg-gray-50 p-3 rounded border border-gray-200 flex-1">
                                        <p class="text-xs text-gray-500">{{ 'Informe escrito' }}</p>
                                        <p class="text-xl font-bold {{ $project->nota_escrita >= 80 ? 'text-green-600' : 'text-red-600' }}">{{ $project->nota_escrita }}%</p>
                                    </div>
                                    <div class="bg-gray-50 p-3 rounded border border-gray-200 flex-1">
                                        <p class="text-xs text-gray-500">{{ 'Desarrollo técnico' }}</p>
                                        <p class="text-xl font-bold {{ $project->nota_tecnica >= ($project->section->trayecto->numero == 3 ? 95 : 80) ? 'text-green-600' : 'text-red-600' }}">{{ $project->nota_tecnica }}%</p>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Equipo -->
                    <div class="bg-white shadow-md rounded-lg border border-gray-200 p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">{{ 'Miembros del Equipo' }} ({{ count($teamMembers) }}/{{ $project->section->maximo_equipo }})</h3>
                        <ul class="divide-y divide-gray-100">
                            @foreach($teamMembers as $member)
                                <li class="py-3 flex justify-between items-center">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">{{ $member->enrollment->student->nombre }}</p>
                                        <p class="text-xs text-gray-500">{{ $member->enrollment->student->email }}</p>
                                    </div>
                                    @if($member->inscripcion_id === $enrollment->id)
                                        <span class="text-xs text-upta-600 font-bold">{{ 'Tú' }}</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Historial de Correcciones -->
                    @php
                        $documents = $project->documents()->whereHas('type', function($q) {
                            $q->where('nombre', 'Protocolo');
                        })->orderBy('created_at', 'desc')->get();
                    @endphp

                    @if($documents->count() > 0)
                        <div class="bg-white shadow-md rounded-lg border border-gray-200 p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">{{ 'Historial de subidas' }}</h3>
                            
                            <div class="space-y-6">
                                @foreach($documents as $index => $doc)
                                    <div class="relative pl-6 border-l-2 border-upta-200">
                                        <div class="absolute -left-[9px] top-1 h-4 w-4 rounded-full bg-upta-500 border-2 border-white"></div>
                                        
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <p class="text-sm font-bold text-gray-900">{{ 'Envio' }} #{{ $documents->count() - $index }}</p>
                                                <p class="text-xs text-gray-500">{{ $doc->created_at->format('d/m/Y h:i A') }}</p>
                                                <a href="{{ route('documents.download', $doc) }}" target="_blank" class="text-xs text-upta-600 hover:underline mt-1 inline-block">
                                                    {{ 'Descargar archivo' }}
                                                </a>
                                            </div>
                                        </div>

                                        @php
                                            $evals = ProjectEvaluation::where('documento_proyecto_id', $doc->id)->with('teacher')->get();
                                        @endphp
                                        
                                        @if($evals->count() > 0)
                                            <div class="mt-3 space-y-2">
                                                @foreach($evals as $eval)
                                                    @if($eval->estado_id === UserStatus::ACTIVE->value)
                                                        @php $bgClass = 'bg-green-50 text-green-800'; $statusText = 'Aprobado'; @endphp
                                                    @elseif($eval->estado_id === UserStatus::PENDING->value)
                                                        @php $bgClass = 'bg-yellow-50 text-yellow-800'; $statusText = 'Pendiente'; @endphp
                                                    @else
                                                        @php $bgClass = 'bg-red-50 text-red-800'; $statusText = 'Rechazado'; @endphp
                                                    @endif

                                                    <div class="text-xs p-2 rounded {{ $bgClass }}">
                                                        <strong>{{ $eval->teacher->nombre }}:</strong> 
                                                        {{ $statusText }}
                                                        
                                                        @if($eval->observaciones && $eval->estado_id !== UserStatus::PENDING->value)
                                                            <br><em>"{{ $eval->observaciones }}"</em>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                </div>

                <!-- Columna Lateral (Acciones e Invitaciones) -->
                <div class="space-y-6">

                    @php
                        $pendingCount = $sentInvitations->where('estado_id', UserStatus::PENDING->value)->count();
                        $totalOccupied = count($teamMembers) + $pendingCount;
                        $hasSpace = $totalOccupied < $project->section->maximo_equipo;

                        $isDeadlineOpen = AcademicActivity::isOpen('protocol_submission');
                        $lateRequest = $project->lateSubmissionRequests()->latest()->first();
                        $hasApprovedLateRequest = $lateRequest && $lateRequest->estado_id === UserStatus::ACTIVE->value;
                        
                        $canSubmitProtocol = $isDeadlineOpen || $hasApprovedLateRequest;
                    @endphp

                    <!-- 1. FORMULARIO DE SUBIDA Y ALERTAS -->
                    @if($project->estado_id === UserStatus::DRAFT->value || $project->estado_id === UserStatus::NEEDS_CORRECTIONS->value)

                        <div class="flex justify-end mb-4">
                            <a href="{{ route('projects.edit', $project) }}" class="text-sm font-semibold text-upta-600 hover:text-upta-800">
                                {{ 'Editar datos del proyecto' }}
                            </a>
                        </div>

                        @if($canSubmitProtocol)
                            <!-- ALERTA DE OBSERVACIONES -->
                            @if($project->estado_id === UserStatus::NEEDS_CORRECTIONS->value)
                                @php
                                    $rejections = $project->evaluations()->where('estado_id', UserStatus::REJECTED->value)->whereNotNull('observaciones')->with('teacher')->get();
                                    $protocolDocLatest = $project->documents()->whereHas('type', function($q) {
                                        $q->where('nombre', 'Protocolo');
                                    })->latest()->first();
                                    $fieldCorrectionsLatest = $protocolDocLatest ? $protocolDocLatest->fieldCorrections()->with('evaluator')->get() : collect();
                                @endphp
                                <div class="bg-red-50 border border-red-200 shadow-md rounded-lg p-6 mb-6">
                                    <h3 class="text-sm font-bold text-red-800 mb-3 uppercase tracking-wider flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                        {{ 'Correcciones Requeridas' }}
                                    </h3>
                                    <ul class="space-y-3 mb-4">
                                        @foreach($rejections as $rejection)
                                            <li class="bg-white p-3 rounded border border-red-100 text-sm">
                                                <p class="text-gray-800 italic">"{{ $rejection->observaciones }}"</p>
                                                <p class="text-xs text-gray-500 mt-2 font-bold">- {{ $rejection->teacher->nombre }}</p>
                                            </li>
                                        @endforeach
                                    </ul>

                                    @if($fieldCorrectionsLatest->count() > 0)
                                        <h4 class="text-xs font-bold text-red-800 mb-2 uppercase tracking-wider">{{ 'Correcciones por Campo' }}</h4>
                                        <div class="space-y-2">
                                            @foreach($fieldCorrectionsLatest as $fc)
                                                <div class="bg-white p-2 rounded border border-red-100 text-sm">
                                                    <div class="flex justify-between items-start mb-1">
                                                        <span class="text-xs font-bold text-gray-600">{{ $fc->clave_marcador }}</span>
                                                        <span class="text-[10px] text-red-500 uppercase">{{ $fc->evaluator->nombre ?? 'Docente' }}</span>
                                                    </div>
                                                    <p class="text-gray-800 italic ml-0">"{{ $fc->correccion }}"</p>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <!-- AVISO SI TIENE PERMISO EXTEMPORÁNEO -->
                            @if(!$isDeadlineOpen && $hasApprovedLateRequest)
                                <div class="bg-green-50 p-4 rounded text-sm text-green-800 border border-green-200 mb-4">
                                    {{ 'Tu solicitud de presentación tardía fue aprobada. Ya puedes subir tu protocolo.' }}
                                </div>
                            @endif

                            <!-- FORMULARIO DE SUBIDA (REEMPLAZA PDF POR FORMULARIO) -->
                            <div class="bg-upta-50 border border-upta-200 shadow-md rounded-lg p-6">
                                <h3 class="text-sm font-bold text-upta-900 mb-3 uppercase tracking-wider">
                                    {{ $project->estado_id === UserStatus::NEEDS_CORRECTIONS->value ? 'Reenviar Protocolo' : 'Enviar Protocolo' }}
                                </h3>

                                <p class="text-sm text-gray-600 mb-4">
                                    {{ 'Completa el formulario del protocolo, previsualiza el documento y envíalo para su revisión.' }}
                                </p>

                            <div class="flex space-x-2">
                                    <a href="{{ route('projects.protocol.fill', $project) }}"
                                       class="flex-1 text-center bg-upta-600 text-white text-sm font-semibold px-4 py-2 rounded hover:bg-upta-700 transition shadow-sm">
                                        {{ 'Llenar formulario del protocolo' }}
                                    </a>
                                    <form action="{{ route('projects.protocol.preview', $project) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full bg-white text-upta-700 text-sm font-semibold px-4 py-2 rounded hover:bg-upta-100 transition border border-upta-300">
                                            {{ 'Previsualizar protocolo' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <!-- BLOQUE DE SOLICITUD EXTEMPORÁNEA -->
                            @if($lateRequest && $lateRequest->estado_id === UserStatus::PENDING->value)
                                <div class="bg-yellow-50 p-4 rounded text-sm text-yellow-800 border border-yellow-200">
                                    {{ 'Tu solicitud de entrega tardía está siendo evaluada por el equipo de coordinación.' }}
                                </div>
                            @elseif($lateRequest && $lateRequest->estado_id === UserStatus::REJECTED->value)
                                <div class="bg-red-50 p-4 rounded text-sm text-red-800 border border-red-200">
                                    <p class="font-bold mb-1">{{ 'Tu solicitud de prórroga fue rechazada.' }}</p>
                                    <p class="text-xs italic">"{{ $lateRequest->motivo }}"</p>
                                </div>
                            @else
                                <div class="bg-gray-50 p-4 rounded border border-gray-200">
                                    <h4 class="font-bold text-gray-800 text-sm mb-2">{{ 'El plazo ya ha vencido.' }}</h4>
                                    <p class="text-xs text-gray-600 mb-3">{{ 'Si necesitas modificar tu protocolo, debes presentar una justificación válida para que el equipo de coordinación la revise.' }}</p>
                                    <form action="{{ route('late-submission.store', $project) }}" method="POST">
                                        @csrf
                                        <textarea name="motivo" rows="3" class="w-full text-sm rounded border-gray-300 mb-2" placeholder="{{ 'Explica los motivos del envío extemporáneo...' }}" required></textarea>
                                        @error('motivo') <p class="text-xs text-red-600 mb-2 font-bold">{{ $message }}</p> @enderror
                                        <button type="submit" class="bg-upta-600 text-white px-4 py-2 rounded text-xs font-bold">{{ 'Solicitar Autorización' }}</button>
                                    </form>
                                </div>
                            @endif
                        @endif
                    @endif

                    <!-- 2. VER DOCUMENTO (Si ya fue enviado) -->
                    @if($project->estado_id === UserStatus::PENDING->value)
                        @php
                            $protocolDoc = $project->documents()->whereHas('type', function($q) {
                                $q->where('nombre', 'Protocolo');
                            })->first();
                        @endphp
                        
                        @if($protocolDoc)
                            <div class="bg-white shadow-md rounded-lg border border-gray-200 p-6">
                                <h3 class="text-sm font-bold text-gray-800 mb-3 uppercase tracking-wider">{{ 'Tu Protocolo' }}</h3>
                                <div class="flex items-center p-3 bg-gray-50 rounded border border-gray-200">
                                    <svg class="h-8 w-8 text-red-500 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path></svg>
                                        <div class="flex-1">
                                            <p class="text-sm font-medium text-gray-900">{{ 'Documento del Protocolo' }}</p>
                                            <a href="{{ route('projects.protocol.download', $project) }}" target="_blank" class="text-xs text-upta-600 hover:underline mt-1 inline-block">
                                                {{ 'Descargar / Ver DOCX' }}
                                            </a>
                                        </div>
                                </div>
                            </div>
                        @endif
                    @endif
                    
                    <!-- 3. Invitar Estudiantes -->
                    @if($project->estado_id === UserStatus::DRAFT->value && $hasSpace && $project->section->activo)
                        <div class="bg-white shadow-md rounded-lg border border-gray-200 p-6">
                            <h3 class="text-sm font-bold text-gray-800 mb-3 uppercase tracking-wider">{{ 'Invitar Compañeros' }}</h3>
                            
                            <form action="{{ route('projects.invite') }}" method="POST">
                                @csrf
                                
                                <div class="mb-3 relative" 
                                    x-data="{
                                        open: false,
                                        search: '',
                                        selectedId: '',
                                        students: {{ Js::from($studentsJson) }}, 
                                        get filteredStudents() {
                                            if (this.search === '') return this.students;
                                            return this.students.filter(s => 
                                                s.name.toLowerCase().includes(this.search.toLowerCase()) || 
                                                s.cedula.includes(this.search)
                                            );
                                        },
                                        selectStudent(id, name) {
                                            this.selectedId = id;
                                            this.search = name;
                                            this.open = false;
                                        }
                                    }" 
                                    @click.away="open = false">
                                    
                                    <div class="relative">
                                        <input 
                                            type="text" 
                                            x-model="search" 
                                            @focus="open = true"
                                            @keydown.escape="open = false"
                                            placeholder="{{ 'Buscar por nombre o cédula...' }}" 
                                            class="w-full text-sm rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500"
                                            autocomplete="off"
                                        >
                                        
                                        <input type="hidden" name="inscripcion_receptor_id" x-model="selectedId" required>

                                        <ul x-show="open" 
                                            x-transition 
                                            class="absolute z-50 mt-1 w-full bg-white shadow-lg max-h-60 rounded-md py-1 text-base ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm" 
                                            style="display: none;">
                                            
                                            <template x-for="student in filteredStudents" :key="student.id">
                                                <li @click="selectStudent(student.id, student.name)" 
                                                    class="cursor-pointer select-none relative py-2 pl-3 pr-9 hover:bg-upta-50 text-gray-900">
                                                    <span x-text="student.name" class="font-medium"></span>
                                                    <span x-text="'(' + student.cedula + ')'" class="text-gray-500 text-xs ml-1"></span>
                                                </li>
                                            </template>
                                            
                                            <li x-show="filteredStudents.length === 0" class="cursor-default select-none relative py-2 pl-3 pr-9 text-gray-500 text-sm">
                                                {{ 'No se encontraron estudiantes.' }}
                                            </li>
                                        </ul>
                                    </div>

                                    <button type="submit" 
                                            :disabled="!selectedId"
                                            class="mt-3 w-full bg-upta-600 text-white text-sm font-semibold px-4 py-2 rounded hover:bg-upta-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
                                        {{ 'Enviar Invitación' }}
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                    <!-- 4. Invitaciones Enviadas -->
                    @if(count($sentInvitations) > 0)
                        <div class="bg-white shadow-md rounded-lg border border-gray-200 p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">{{ 'Invitaciones Enviadas' }}</h3>
                            <ul class="divide-y divide-gray-100">
                                @foreach($sentInvitations as $invitation)
                                    <li class="py-3 flex justify-between items-center">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $invitation->receiver->student->nombre }}</p>
                                            <p class="text-xs text-gray-500">{{ $invitation->receiver->student->email }}</p>
                                        </div>
                                        
                                        <!-- Estado de la invitación -->
                                        @if($invitation->estado_id === UserStatus::PENDING->value)
                                            <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">
                                                {{ 'Pendiente' }}
                                            </span>
                                        @elseif($invitation->estado_id === UserStatus::ACTIVE->value)
                                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold">
                                                {{ 'Aceptado' }}
                                            </span>
                                        @elseif($invitation->estado_id === UserStatus::REJECTED->value)
                                            <span class="px-2 py-1 bg-red-100 text-red-800 rounded-full text-xs font-semibold">
                                                {{ 'Rechazado' }}
                                            </span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- GESTIÓN DE TUTOR -->
                    @if($project->section->trayecto->numero === 1)
                        <div class="bg-white shadow-md rounded-lg border border-gray-200 p-6 mt-6">
                            <h3 class="text-sm font-bold text-gray-800 mb-3 uppercase tracking-wider">{{ 'Tutor Académico' }}</h3>
                            <p class="text-sm text-gray-500">{{ 'Los estudiantes del Trayecto 1 no requieren tutor académico. Tu profesor de la materia te guiará.' }}</p>
                        </div>
                    @elseif($project->estado_id === UserStatus::ACTIVE->value)
                        <div class="bg-white shadow-md rounded-lg border border-gray-200 p-6">
                            <h3 class="text-sm font-bold text-gray-800 mb-3 uppercase tracking-wider">{{ 'Tutor Académico' }}</h3>
                            <p class="text-xs text-gray-600 mb-4">{{ 'Gestiona tu solicitud de tutor y revisa tu bitácora de tutorías.' }}</p>
                            <a href="{{ route('tutors.student.index') }}" class="block text-center w-full bg-upta-50 text-upta-700 border border-upta-200 text-sm font-semibold px-4 py-2 rounded hover:bg-upta-100 transition">
                                {{ 'Ir a Mi Tutor' }}
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        @endif
    </div>
</x-app-layout>