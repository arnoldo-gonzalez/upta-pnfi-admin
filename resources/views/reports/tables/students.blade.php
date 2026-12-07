@use('App\Enums\UserStatus')

<table>
    <thead>
        <tr>
            <th>{{ 'Cédula' }}</th>
            <th>{{ 'Nombre' }}</th>
            <th>{{ 'Correo electrónico' }}</th>
            <th>{{ 'Sección' }}</th>
            <th>{{ 'Estado' }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $student)
            <tr>
                <td>{{ $student->cedula }}</td>
                <td>{{ $student->nombre }}</td>
                <td>{{ $student->email }}</td>
                <td>
                    @php
                        $enrollment = $student->enrollments->first();
                    @endphp
                    @if($enrollment && $enrollment->section)
                        {{ $enrollment->section->nombre }} - {{ $enrollment->section->trayecto->nombre }}
                    @else
                        N/A
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                    @if($student->estado_id === UserStatus::PENDING->value)
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            {{ 'Pendiente' }}
                        </span>
                    @elseif($student->estado_id === UserStatus::ACTIVE->value)
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            {{ 'Activo' }}
                        </span>
                    @else
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                            {{ 'Rechazado' }}
                        </span>
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>