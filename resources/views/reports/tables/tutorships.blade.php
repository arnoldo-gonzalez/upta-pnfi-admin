<table>
    <thead>
        <tr>
            <th>{{ 'Proyecto' }}</th>
            <th>{{ 'Sección' }}</th>
            <th>{{ 'Tutor Asignado' }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $project)
            <tr>
                <td>
                    <strong>{{ $project->titulo }}</strong><br>
                    <span style="font-size: 10px; color: #666;">{{ $project->codigo ?? 'N/A' }}</span>
                </td>
                <td>{{ $project->section->nombre }} - {{ $project->section->trayecto->nombre }}<br>({{ $project->section->periodo }})</td>
                <td>{{ $project->tutor->nombre ?? 'N/A' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>