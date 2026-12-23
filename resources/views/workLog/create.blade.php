<x-app-layout>
    <h1>Novi rad</h1>

    <form action="{{ route('work-logs.store') }}" method="POST">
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

        <label for="work_date">Datum</label><br>
        <input type="date" id="work_date" name="work_date" value="{{ old('work_date') }}">
        @error('work_date')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="work_type">Vrsta rada (npr. orezivanje, prskanje)</label><br>
        <input type="text" id="work_type" name="work_type" value="{{ old('work_type') }}">
        @error('work_type')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="description">Opis</label><br>
        <input type="text" id="description" name="description" value="{{ old('description') }}">
        @error('description')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Sačuvaj</button>
        <a href="{{ route('work-logs.index') }}">Odustani</a>
    </form>
</x-app-layout>