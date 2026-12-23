<x-app-layout>
    <h1>Spisak troškova</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('expenses.create') }}">Novi trošak</a>

    <table border="1">
        <tr>
            <th>Datum</th>
            <th>Kategorija</th>
            <th>Opis</th>
            <th>Platio</th>
            <th>Iznos</th>
            <th>Po vlasniku</th>
            <th>Status</th>
            <th></th>
        </tr>
        @foreach ($expenses as $expense)
            <tr>
                <td>{{ $expense->expense_date->format('d.m.Y.') }}</td>
                <td>{{ $expense->expenseCategory->name }}</td>
                <td>{{ $expense->description }}</td>
                <td>{{ $expense->user->name }}</td>
                <td>{{ $expense->amount }} din</td>
                <td>{{ $expense->sharePerOwner() }} din</td>
                <td>{{ $expense->status }}</td>
                <td><a href="{{ route('expenses.edit', $expense) }}">Izmeni</a></td>
            </tr>
        @endforeach
    </table>
</x-app-layout>