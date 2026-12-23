<x-app-layout>
    <h1>Nova kategorija</h1>

    <form action="{{ route('expense-categories.store') }}" method="POST">
        @csrf

        <label for="name">Naziv</label><br>
        <input type="text" id="name" name="name" value="{{ old('name') }}">
        @error('name')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Sačuvaj</button>
        <a href="{{ route('expense-categories.index') }}">Odustani</a>
    </form>
</x-app-layout>