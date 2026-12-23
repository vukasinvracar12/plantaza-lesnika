<x-app-layout>
    <h1>Spisak radova</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('work-logs.create') }}">Novi rad</a>

    <table border="1">
        <tr>
            <th>Datum</th>
            <th>Parcela</th>
            <th>Vrsta rada</th>
            <th>Opis</th>
            <th>Uneo</th>
            <th></th>
        </tr>
        @foreach ($workLogs as $workLog)
            <tr>
                <td>{{ $workLog->work_date->format('d.m.Y.') }}</td>
                <td>{{ $workLog->parcel->name }}</td>
                <td>{{ $workLog->work_type }}</td>
                <td>{{ $workLog->description }}</td>
                <td>{{ $workLog->user->name }}</td>
                <td><a href="{{ route('work-logs.edit', $workLog) }}">Izmeni</a></td>
            </tr>
        @endforeach
    </table>
</x-app-layout>