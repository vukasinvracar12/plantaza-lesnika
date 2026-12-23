<x-app-layout>
    <h1>Obračun među vlasnicima</h1>

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <form action="{{ route('settlement.index') }}" method="GET">
        <label for="from">Od</label>
        <input type="date" id="from" name="from" value="{{ $from }}">

        <label for="to">Do</label>
        <input type="date" id="to" name="to" value="{{ $to }}">

        <button type="submit">Prikaži obračun</button>
    </form>

    @if ($message)
        <p>{{ $message }}</p>
    @endif

    @if (count($rows) > 0)
        <h2>Obračun za period {{ $from }} do {{ $to }}</h2>
        <table border="1">
            <tr>
                <th>Vlasnik</th>
                <th>Uplatio (din)</th>
                <th>Treba da plati (din)</th>
                <th>Razlika (din)</th>
            </tr>
            @foreach ($rows as $row)
                <tr>
                    <td>{{ $row['name'] }}</td>
                    <td>{{ $row['paid'] }}</td>
                    <td>{{ $row['share'] }}</td>
                    <td>{{ $row['diff'] }}</td>
                </tr>
            @endforeach
        </table>

        <h2>Dugovanja</h2>
        @forelse ($debts as $debt)
            <p>{{ $debt['debtor'] }} duguje {{ $debt['creditor'] }} {{ $debt['amount'] }} din.</p>
        @empty
            <p>Nema dugovanja, svi su izravnati.</p>
        @endforelse

        <form action="{{ route('settlement.confirm') }}" method="POST">
            @csrf
            <input type="hidden" name="from" value="{{ $from }}">
            <input type="hidden" name="to" value="{{ $to }}">
            <button type="submit">Potvrdi obračun</button>
        </form>
    @endif
</x-app-layout>