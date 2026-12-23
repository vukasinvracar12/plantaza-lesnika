<x-app-layout>
    <h1>Evidencija plantaže lešnika</h1>

    <p>Prijavljen korisnik: {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>

    <ul>
        @if (auth()->user()->role == 'vlasnik')
            <li><a href="{{ route('expenses.index') }}">Troškovi</a></li>
            <li><a href="{{ route('settlement.index') }}">Obračun među vlasnicima</a></li>
            <li><a href="{{ route('parcels.index') }}">Parcele</a></li>
            <li><a href="{{ route('expense-categories.index') }}">Kategorije troškova</a></li>
        @endif
        <li><a href="{{ route('harvests.index') }}">Berbe</a></li>
        <li><a href="{{ route('work-logs.index') }}">Radovi</a></li>
    </ul>
</x-app-layout>