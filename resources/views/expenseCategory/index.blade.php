<x-app-layout>
    <h1>Kategorije troškova</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="{{ route('expense-categories.create') }}">Nova kategorija</a>

    <table border="1">
        <tr>
            <th>Naziv</th>
            <th></th>
        </tr>
        @foreach ($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td><a href="{{ route('expense-categories.edit', $category) }}">Izmeni</a></td>
            </tr>
        @endforeach
    </table>
</x-app-layout>