<x-app-layout>
    <h1>Izmena troška</h1>

    <form action="{{ route('expenses.update', $expense) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="expense_date">Datum</label><br>
        <input type="date" id="expense_date" name="expense_date" value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}">
        @error('expense_date')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="expense_category_id">Kategorija</label><br>
        <select id="expense_category_id" name="expense_category_id">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('expense_category_id', $expense->expense_category_id) == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('expense_category_id')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="amount">Iznos (din)</label><br>
        <input type="text" id="amount" name="amount" value="{{ old('amount', $expense->amount) }}">
        @error('amount')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="user_id">Platio</label><br>
        <select id="user_id" name="user_id">
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected(old('user_id', $expense->user_id) == $user->id)>
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
        @error('user_id')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <label for="description">Opis</label><br>
        <input type="text" id="description" name="description" value="{{ old('description', $expense->description) }}">
        @error('description')
            <p>{{ $message }}</p>
        @enderror
        <br><br>

        <button type="submit">Sačuvaj</button>
        <a href="{{ route('expenses.index') }}">Odustani</a>
    </form>

    <form action="{{ route('expenses.destroy', $expense) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Obriši trošak</button>
    </form>
</x-app-layout>