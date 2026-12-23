<?php

namespace App\Http\Controllers;

use App\Models\Parcel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParcelController extends Controller
{
    // samo vlasnik sme da radi sa parcelama, radnik dobija gresku 403
    private function samoVlasnik(): void
    {
        if (request()->user()->role != 'vlasnik') {
            abort(403);
        }
    }

    public function index(): View
    {
        $this->samoVlasnik();

        return view('parcel.index', [
            'parcels' => Parcel::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->samoVlasnik();

        return view('parcel.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->samoVlasnik();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'area_ha' => ['required', 'numeric', 'gt:0'],
            'tree_count' => ['required', 'integer', 'min:1'],
        ], [
            'name.required' => 'Unesite naziv parcele.',
            'area_ha.gt' => 'Površina mora biti veća od 0.',
            'tree_count.min' => 'Broj stabala mora biti najmanje 1.',
        ]);

        Parcel::create($data);

        return redirect()->route('parcels.index')
            ->with('success', 'Parcela je sačuvana.');
    }

    public function show(Parcel $parcel): View
    {
        $this->samoVlasnik();

        return view('parcel.show', [
            'parcel' => $parcel,
        ]);
    }

    public function edit(Parcel $parcel): View
    {
        $this->samoVlasnik();

        return view('parcel.edit', [
            'parcel' => $parcel,
        ]);
    }

    public function update(Request $request, Parcel $parcel): RedirectResponse
    {
        $this->samoVlasnik();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'area_ha' => ['required', 'numeric', 'gt:0'],
            'tree_count' => ['required', 'integer', 'min:1'],
        ], [
            'name.required' => 'Unesite naziv parcele.',
            'area_ha.gt' => 'Površina mora biti veća od 0.',
            'tree_count.min' => 'Broj stabala mora biti najmanje 1.',
        ]);

        $parcel->update($data);

        return redirect()->route('parcels.index')
            ->with('success', 'Parcela je izmenjena.');
    }

    public function destroy(Parcel $parcel): RedirectResponse
    {
        $this->samoVlasnik();

        $parcel->delete();

        return redirect()->route('parcels.index')
            ->with('success', 'Parcela je obrisana.');
    }
}
