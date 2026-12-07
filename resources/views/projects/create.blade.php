<x-app-layout>
    <div class="max-w-4xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="mb-6 flex items-center space-x-4">
            <a href="{{ route('projects.index') }}" class="text-gray-500 hover:text-upta-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            </a>
            <x-heading level="h1" class="mb-0">{{ 'Registrar Proyecto' }}</x-heading>
        </div>

        <div class="bg-white shadow-md rounded-lg p-6 border border-gray-200">
            <form action="{{ route('projects.store') }}" method="POST">
                @csrf

                <!-- Título -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">{{ 'Título del Proyecto' }}</label>
                    <input type="text" name="titulo" value="{{ old('titulo') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                    @error('titulo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Eje Temático (Informativo) -->
                @if(isset($thematicAxis))
                <div class="mb-4 bg-upta-50 border border-upta-200 p-4 rounded-md flex items-start">
                    <svg class="w-5 h-5 text-upta-600 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h4 class="text-sm font-bold text-upta-900">{{ 'Eje Temático:' }} {{ $thematicAxis->nombre }}</h4>
                        <p class="text-xs text-upta-700 mt-1">
                            {{ 'Tu proyecto debe alinearse estrictamente con este eje temático según tu año académico. Las líneas de investigación mostradas a continuación están restringidas a este marco.' }}
                        </p>
                    </div>
                </div>
                @endif

                <!-- Línea de Investigación -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">{{ 'Línea de Investigación' }}</label>
                    <select name="linea_investigacion_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>
                        <option value="">{{ 'Seleccione una línea' }}</option>
                        @foreach ($investigationLines as $line)
                            <option value="{{ $line->id }}" {{ old('linea_investigacion_id') == $line->id ? 'selected' : '' }}>{{ $line->nombre }}</option>
                        @endforeach
                    </select>
                    @error('linea_investigacion_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <!-- Justificación -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700">{{ 'Justificación' }}</label>
                    <textarea name="justificacion" rows="4" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-upta-500 focus:ring-upta-500" required>{{ old('justificacion') }}</textarea>
                    @error('justificacion') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="bg-upta-600 text-white px-6 py-2 rounded-md font-semibold hover:bg-upta-700 transition shadow-sm">
                        {{ 'Crear Proyecto' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>