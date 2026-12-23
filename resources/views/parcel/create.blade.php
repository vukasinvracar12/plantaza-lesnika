<x-app-layout>
    <h1>Nova parcela</h1>

    <form action="{{ route('parcels.store') }}" method="POST">
        @csrf

        <label for="name">Naziv</label><br>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
        @error('name')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="area_ha">Površina (ha)</label><br>
        <input type="text" id="area_ha" name="area_ha" value="{{ old('area_ha') }}">
        @error('area_ha')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="tree_count">Broj stabala</label><br>
        <input type="text" id="tree_count" name="tree_count" value="{{ old('tree_count') }}">
        @error('tree_count')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Sačuvaj</button>
        <a href="{{ route('parcels.index') }}">Odustani</a>
    </form>
</x-app-layout>