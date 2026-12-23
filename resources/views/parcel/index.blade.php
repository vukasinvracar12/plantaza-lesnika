<x-app-layout>
    <h1>Parcele</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('parcels.create') }}">Nova parcela</a>

    <table border="1">
        <tr>
            <th>Naziv</th>
            <th>Površina (ha)</th>
            <th>Broj stabala</th>
            <th></th>
        </tr>
        @foreach ($parcels as $parcel)
            <tr>
                <td>{{ $parcel->name }}</td>
                <td>{{ $parcel->area_ha }}</td>
                <td>{{ $parcel->tree_count }}</td>
                <td><a href="{{ route('parcels.edit', $parcel) }}">Izmeni</a></td>
            </tr>
        @endforeach
    </table>
</x-app-layout>