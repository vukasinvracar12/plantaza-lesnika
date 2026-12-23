<x-app-layout>
    <h1>Izmena rada</h1>

    <form action="{{ route('work-logs.update', $workLog) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="parcel_id">Parcela</label><br>
        <select id="parcel_id" name="parcel_id">
            @foreach ($parcels as $parcel)
                <option value="{{ $parcel->id }}" @selected(old('parcel_id', $workLog->parcel_id) == $parcel->id)>
                    {{ $parcel->name }}
                </option>
            @endforeach
        </select>
        @error('parcel_id')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="work_date">Datum</label><br>
        <input type="date" id="work_date" name="work_date" value="{{ old('work_date', $workLog->work_date->format('Y-m-d')) }}">
        @error('work_date')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="work_type">Vrsta rada</label><br>
        <input type="text" id="work_type" name="work_type" value="{{ old('work_type', $workLog->work_type) }}">
        @error('work_type')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="description">Opis</label><br>
        <input type="text" id="description" name="description" value="{{ old('description', $workLog->description) }}">
        @error('description')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Sačuvaj</button>
        <a href="{{ route('work-logs.index') }}">Odustani</a>
    </form>

    <form action="{{ route('work-logs.destroy', $workLog) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Obriši rad</button>
    </form>
</x-app-layout>