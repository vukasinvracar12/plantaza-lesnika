<x-app-layout>
    <h1>Izmena kategorije</h1>

    <form action="{{ route('expense-categories.update', $expenseCategory) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Naziv</label><br>
        <input type="text" id="name" name="name" value="{{ old('name', $expenseCategory->name) }}">
        @error('name')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Sačuvaj</button>
        <a href="{{ route('expense-categories.index') }}">Odustani</a>
    </form>

    <form action="{{ route('expense-categories.destroy', $expenseCategory) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Obriši kategoriju</button>
    </form>
</x-app-layout>