<table>
    <thead>
        <tr>
            <th>{{ 'Proyecto' }}</th>
            <th>{{ 'Sección' }}</th>
            <th>{{ 'Estudiantes' }}</th>
            <th>{{ 'Estado' }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $project)
            <tr>
                <td>
                    <strong>{{ $project->titulo }}</strong><br>
                    <span style="font-size: 10px; color: #666;">{{ $project->investigationLine->nombre }}</span>
                </td>
                <td>{{ $project->section->nombre }} - {{ $project->section->trayecto->nombre }}<br>({{ $project->section->periodo }})</td>
                <td>
                    <ul style="margin: 0; padding-left: 15px;">
                        @foreach($project->students as $student)
                            <li>{{ $student->enrollment->student->nombre }}</li>
                        @endforeach
                    </ul>
                </td>
                <td>{{ $project->status->nombre ?? 'Sin estado' }}</td>
            </tr>
        @endforeach
    </tbody>
</table>