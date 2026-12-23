<x-app-layout>
    <h1>Nova berba</h1>

    <form action="{{ route('harvests.store') }}" method="POST">
        @csrf

        <label for="parcel_id">Parcela</label><br>
        <select id="parcel_id" name="parcel_id">
            <option value="">Izaberi parcelu iz liste</option>
            @foreach ($parcels as $parcel)
                <option value="{{ $parcel->id }}" @selected(old('parcel_id') == $parcel->id)>
                    {{ $parcel->name }}
                </option>
            @endforeach
        </select>
        @error('parcel_id')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="harvest_date">Datum</label><br>
        <input type="date" id="harvest_date" name="harvest_date" value="{{ old('harvest_date') }}">
        @error('harvest_date')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="quantity_kg">Ubrana količina (kg)</label><br>
        <input type="text" id="quantity_kg" name="quantity_kg" value="{{ old('quantity_kg') }}">
        @error('quantity_kg')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Sačuvaj</button>
        <a href="{{ route('harvests.index') }}">Odustani</a>
    </form>
</x-app-layout>