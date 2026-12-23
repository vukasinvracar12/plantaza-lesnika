<x-app-layout>
    <h1>Izmena parcele</h1>

    <form action="{{ route('parcels.update', $parcel) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Naziv</label><br>
        <input type="text" id="name" name="name" value="{{ old('name', $parcel->name) }}">
        @error('name')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="area_ha">Površina (ha)</label><br>
        <input type="text" id="area_ha" name="area_ha" value="{{ old('area_ha', $parcel->area_ha) }}">
        @error('area_ha')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="tree_count">Broj stabala</label><br>
        <input type="text" id="tree_count" name="tree_count" value="{{ old('tree_count', $parcel->tree_count) }}">
        @error('tree_count')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Sačuvaj</button>
        <a href="{{ route('parcels.index') }}">Odustani</a>
    </form>

    <form action="{{ route('parcels.destroy', $parcel) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Obriši parcelu</button>
    </form>
</x-app-layout>