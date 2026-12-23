<x-app-layout>
    <h1>Izmena berbe</h1>

    <form action="{{ route('harvests.update', $harvest) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="parcel_id">Parcela</label><br>
        <select id="parcel_id" name="parcel_id">
            @foreach ($parcels as $parcel)
                <option value="{{ $parcel->id }}" @selected(old('parcel_id', $harvest->parcel_id) == $parcel->id)>
                    {{ $parcel->name }}
                </option>
            @endforeach
        </select>
        @error('parcel_id')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="harvest_date">Datum</label><br>
        <input type="date" id="harvest_date" name="harvest_date" value="{{ old('harvest_date', $harvest->harvest_date->format('Y-m-d')) }}">
        @error('harvest_date')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="quantity_kg">Ubrana količina (kg)</label><br>
        <input type="text" id="quantity_kg" name="quantity_kg" value="{{ old('quantity_kg', $harvest->quantity_kg) }}">
        @error('quantity_kg')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Sačuvaj</button>
        <a href="{{ route('harvests.index') }}">Odustani</a>
    </form>

    <form action="{{ route('harvests.destroy', $harvest) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Obriši berbu</button>
    </form>
</x-app-layout>