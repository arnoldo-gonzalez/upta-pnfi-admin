<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ 'Centro de Ayuda - UPTA PNFI' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased font-sans bg-gray-50 flex flex-col min-h-screen">
        
        <!-- Navbar -->
        <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 flex items-center">
                            <x-application-logo class="block h-8 w-auto fill-current text-upta-700" />
                            <span class="ml-3 font-bold text-xl text-upta-900 tracking-tight">{{ 'UPTA PNFI' }}</span>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ url('/dashboard') }}" class="bg-upta-600 text-white px-4 py-2 rounded-md text-sm font-semibold hover:bg-upta-700 transition shadow-sm">{{ 'Ir al Panel' }}</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-upta-900 transition">{{ 'Acceder' }}</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="bg-upta-600 text-white px-4 py-2 rounded-md text-sm font-semibold hover:bg-upta-700 transition shadow-sm">{{ 'Registro' }}</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero / Header -->
        <header class="bg-upta-900 py-16 text-center">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-extrabold text-white sm:text-4xl">
                    {{ 'Centro de Ayuda' }}
                </h1>
                <p class="mt-4 text-lg text-upta-100">
                    {{ 'Encuentra guías, flujos de trabajo y respuestas a preguntas frecuentes sobre el Sistema de Gestión de Proyectos Socio-Tecnológicos.' }}
                </p>
            </div>
        </header>

        <!-- Guías por Rol -->
        <main class="flex-1 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 border-b border-gray-200 pb-2">{{ 'Flujos de Trabajo por Rol' }}</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <!-- Guía del Estudiante -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">{{ 'Para Estudiantes' }}</h3>
                        </div>
                        <ol class="space-y-4 text-sm text-gray-600 list-decimal list-inside">
                            <li><strong class="text-gray-900">{{ 'Crea tu cuenta' }}:</strong> {{ 'Regístrate con tus credenciales y selecciona tu sección.' }}</li>
                            <li><strong class="text-gray-900">{{ 'Forma tu equipo' }}:</strong> {{ 'Crea un proyecto e invita a tus compañeros.' }}</li>
                            <li><strong class="text-gray-900">{{ 'Enviar Protocolo' }}:</strong> {{ 'Sube tu protocolo en PDF para su evaluación.' }}</li>
                            <li><strong class="text-gray-900">{{ 'Elige un Tutor' }}:</strong> {{ 'Una vez aprobado, selecciona un tutor académico.' }}</li>
                            <li><strong class="text-gray-900">{{ 'Registra tus reuniones' }}:</strong> {{ 'Sube minutas y archivos a tu bitácora de tutorías.' }}</li>
                        </ol>
                    </div>

                    <!-- Guía del Docente -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-green-100 text-green-600 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">{{ 'Para Docentes' }}</h3>
                        </div>
                        <ol class="space-y-4 text-sm text-gray-600 list-decimal list-inside">
                            <li><strong class="text-gray-900">{{ 'Evalúa Protocolos' }}:</strong> {{ 'Revisa los protocolos asignados y apruébalos o recházalos con observaciones.' }}</li>
                            <li><strong class="text-gray-900">{{ 'Gestiona Tutorías' }}:</strong> {{ 'Acepta o rechaza solicitudes de tutoría de los equipos estudiantiles.' }}</li>
                            <li><strong class="text-gray-900">{{ 'Revisar Bitácoras' }}:</strong> {{ 'Verifica y aprueba las minutas subidas por tus tutorados.' }}</li>
                        </ol>
                    </div>

                    <!-- Guía del Coordinador -->
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center mb-4">
                            <div class="w-10 h-10 bg-upta-100 text-upta-600 rounded-full flex items-center justify-center mr-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">{{ 'Para Coordinadores' }}</h3>
                        </div>
                        <ol class="space-y-4 text-sm text-gray-600 list-decimal list-inside">
                            <li><strong class="text-gray-900">{{ 'Configura Secciones' }}:</strong> {{ 'Crea periodos académicos y ciérralos al finalizar el año.' }}</li>
                            <li><strong class="text-gray-900">{{ 'Asignar Evaluadores' }}:</strong> {{ 'Asigna docentes para revisar los protocolos de los estudiantes.' }}</li>
                            <li><strong class="text-gray-900">{{ 'Publica Eventos' }}:</strong> {{ 'Crea eventos como defensas o fechas límite visibles en el calendario.' }}</li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Preguntas Frecuentes (FAQ) -->
            <div class="max-w-3xl mx-auto">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 border-b border-gray-200 pb-2">{{ 'Preguntas Frecuentes' }}</h2>
                
                <div class="space-y-4">
                    <!-- FAQ 1 -->
                    <details class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden group">
                        <summary class="px-6 py-4 font-semibold text-gray-900 cursor-pointer list-none flex justify-between items-center hover:bg-gray-50 transition">
                            {{ '¿Qué pasa si rechazan mi protocolo?' }}
                            <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </summary>
                        <div class="px-6 py-4 border-t border-gray-100 text-sm text-gray-600 bg-gray-50">
                            {{ 'Recibirás una notificación y una alerta roja en la página de tu proyecto con las observaciones de los evaluadores. Puedes corregir el documento y subir una nueva versión (Envío 2) para ser evaluado nuevamente por los mismos docentes.' }}
                        </div>
                    </details>

                    <!-- FAQ 2 -->
                    <details class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden group">
                        <summary class="px-6 py-4 font-semibold text-gray-900 cursor-pointer list-none flex justify-between items-center hover:bg-gray-50 transition">
                            {{ '¿Puedo elegir a cualquier docente como tutor?' }}
                            <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </summary>
                        <div class="px-6 py-4 border-t border-gray-100 text-sm text-gray-600 bg-gray-50">
                            {{ 'Puedes elegir a cualquier docente activo del sistema, con una excepción: el docente que es el asesor actual de tu sección (el que dicta la materia) no puede ser tu tutor de proyecto.' }}
                        </div>
                    </details>

                    <!-- FAQ 3 -->
                    <details class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden group">
                        <summary class="px-6 py-4 font-semibold text-gray-900 cursor-pointer list-none flex justify-between items-center hover:bg-gray-50 transition">
                            {{ '¿Por qué no puedo invitar a más miembros a mi equipo?' }}
                            <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </summary>
                        <div class="px-6 py-4 border-t border-gray-100 text-sm text-gray-600 bg-gray-50">
                            {{ 'Cada sección tiene un tamaño máximo de equipo establecido por el coordinador. Además, si ya enviaste invitaciones que están pendientes, estas cuentan para el límite para evitar sobrepasar la capacidad del equipo.' }}
                        </div>
                    </details>

                    <!-- FAQ 4 -->
                    <details class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden group">
                        <summary class="px-6 py-4 font-semibold text-gray-900 cursor-pointer list-none flex justify-between items-center hover:bg-gray-50 transition">
                            {{ '¿Qué pasa cuando se cierra el periodo académico?' }}
                            <svg class="w-5 h-5 text-gray-500 group-open:rotate-180 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </summary>
                        <div class="px-6 py-4 border-t border-gray-100 text-sm text-gray-600 bg-gray-50">
                            {{ 'Una vez que el coordinador cierra el periodo, los estudiantes no pueden crear nuevos proyectos, enviar invitaciones ni solicitar tutores. Aún puedes consultar los detalles de tu proyecto y descargar documentos.' }}
                        </div>
                    </details>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-900 text-gray-400 py-8 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center md:flex md:justify-between md:text-left">
                <p>&copy; {{ date('Y') }} UPTA "Federico Brito Figueroa" - Extensión Maracay.</p>
                <p class="mt-2 md:mt-0">{{ 'Desarrollado para la Coordinación del PNFI' }}</p>
            </div>
        </footer>
    </body>
</html>