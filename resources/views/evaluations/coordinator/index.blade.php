<x-app-layout>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <x-heading level="h1">{{ 'Evaluaciones de Proyectos' }}</x-heading>

        <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200 mt-6">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-upta-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-upta-900 uppercase">{{ 'Proyecto' }}</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-upta-900 uppercase">{{ 'Sección' }}</th>
                        <th class="px-6 py-3 text-center text-xs font-bold text-upta-900 uppercase">{{ 'Acciones' }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($projects as $project)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $project->titulo }}</div>
                                <div class="text-xs text-gray-500">{{ $project->investigationLine->nombre }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $project->section->nombre }} - {{ $project->section->trayecto->nombre }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('evaluations.coordinator.assign', $project) }}" class="bg-upta-600 text-white px-3 py-1.5 rounded-md text-xs font-bold hover:bg-upta-700 transition">
                                    {{ 'Asignar Evaluadores' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-6 py-10 text-center text-gray-500">{{ 'No hay proyectos pendientes por evaluar.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="px-6 py-4 border-t border-gray-200">{{ $projects->links() }}</div>
        </div>
    </div>
</x-app-layout>