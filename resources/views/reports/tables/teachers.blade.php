@use('App\Enums\UserStatus')

<table>
    <thead>
        <tr>
            <th>{{ 'Cédula' }}</th>
            <th>{{ 'Docente' }}</th>
            <th>{{ 'Contacto' }}</th>
            <th>{{ 'Estado' }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $teacher)
            <tr>
                <td>{{ $teacher->cedula }}</td>
                <td>
                    <strong>{{ $teacher->nombre }}</strong><br>
                    <span style="font-size: 10px; color: #666;">{{ $teacher->email }}</span>
                </td>
                <td>{{ $teacher->telefono }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-center">
                    @if($teacher->estado_id === UserStatus::PENDING->value)
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            {{ 'Pendiente' }}
                        </span>
                    @elseif($teacher->estado_id === UserStatus::ACTIVE->value)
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