<x-app-layout>
    <h1>Spisak berbi</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('harvests.create') }}">Nova berba</a>

    <table border="1">
        <tr>
            <th>Datum</th>
            <th>Parcela</th>
            <th>Količina (kg)</th>
            <th>Prinos po stablu (kg)</th>
            <th>Uneo</th>
            <th></th>
        </tr>
        @foreach ($harvests as $harvest)
            <tr>
                <td>{{ $harvest->harvest_date->format('d.m.Y.') }}</td>
                <td>{{ $harvest->parcel->name }}</td>
                <td>{{ $harvest->quantity_kg }}</td>
                <td>{{ round($harvest->quantity_kg / $harvest->parcel->tree_count, 2) }}</td>
                <td>{{ $harvest->user->name }}</td>
                <td><a href="{{ route('harvests.edit', $harvest) }}">Izmeni</a></td>
            </tr>
        @endforeach
    </table>

    @if (auth()->user()->role == 'vlasnik')
        <h2>Prinos po parceli</h2>
        <table border="1">
            <tr>
                <th>Parcela</th>
                <th>Broj stabala</th>
                <th>Ukupno ubrano (kg)</th>
                <th>Prinos po stablu (kg)</th>
            </tr>
            @foreach ($parcels as $parcel)
                <tr>
                    <td>{{ $parcel->name }}</td>
                    <td>{{ $parcel->tree_count }}</td>
                    <td>{{ $parcel->harvests->sum('quantity_kg') }}</td>
                    <td>{{ $parcel->yieldPerTree() }}</td>
                </tr>
            @endforeach
        </table>
    @endif
</x-app-layout>