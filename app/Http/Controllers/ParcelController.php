<?php

namespace App\Http\Controllers;

use App\Http\Requests\ParcelStoreRequest;
use App\Http\Requests\ParcelUpdateRequest;
use App\Models\Parcel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParcelController extends Controller
{
    public function index(Request $request): Response
    {
        $parcels = Parcel::all();

        return view('parcel.index', [
            'parcels' => $parcels,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('parcel.create');
    }

    public function store(ParcelStoreRequest $request): Response
    {
        $parcel = Parcel::create($request->validated());

        $request->session()->flash('parcel.id', $parcel->id);

        return redirect()->route('parcels.index');
    }

    public function show(Request $request, Parcel $parcel): Response
    {
        return view('parcel.show', [
            'parcel' => $parcel,
        ]);
    }

    public function edit(Request $request, Parcel $parcel): Response
    {
        return view('parcel.edit', [
            'parcel' => $parcel,
        ]);
    }

    public function update(ParcelUpdateRequest $request, Parcel $parcel): Response
    {
        $parcel->update($request->validated());

        $request->session()->flash('parcel.id', $parcel->id);

        return redirect()->route('parcels.index');
    }

    public function destroy(Request $request, Parcel $parcel): Response
    {
        $parcel->delete();

        return redirect()->route('parcels.index');
    }
}
