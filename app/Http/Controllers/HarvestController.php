<?php

namespace App\Http\Controllers;

use App\Http\Requests\HarvestStoreRequest;
use App\Http\Requests\HarvestUpdateRequest;
use App\Models\Harvest;
use App\Models\Parcel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HarvestController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // radnik vidi samo svoje berbe, vlasnik vidi sve
        if ($user->role == 'radnik') {
            $harvests = Harvest::where('user_id', $user->id)->orderBy('harvest_date', 'desc')->get();
        } else {
            $harvests = Harvest::orderBy('harvest_date', 'desc')->get();
        }

        return view('harvest.index', [
            'harvests' => $harvests,
            'parcels' => Parcel::all(),
        ]);
    }

    public function create(): View
    {
        return view('harvest.create', [
            'parcels' => Parcel::orderBy('name')->get(),
        ]);
    }

    public function store(HarvestStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $harvest = Harvest::create($data);

        // prinos po stablu za ovu berbu
        $parcel = Parcel::find($harvest->parcel_id);
        $yield = round($harvest->quantity_kg / $parcel->tree_count, 2);

        return redirect()->route('harvests.index')
            ->with('success', 'Berba je sačuvana. Prinos po stablu: ' . $yield . ' kg.');
    }

    public function show(Harvest $harvest): View
    {
        return view('harvest.show', [
            'harvest' => $harvest,
        ]);
    }

    public function edit(Harvest $harvest): View
    {
        return view('harvest.edit', [
            'harvest' => $harvest,
            'parcels' => Parcel::orderBy('name')->get(),
        ]);
    }

    public function update(HarvestUpdateRequest $request, Harvest $harvest): RedirectResponse
    {
        $harvest->update($request->validated());

        return redirect()->route('harvests.index')
            ->with('success', 'Berba je izmenjena.');
    }

    public function destroy(Harvest $harvest): RedirectResponse
    {
        $harvest->delete();

        return redirect()->route('harvests.index')
            ->with('success', 'Berba je obrisana.');
    }
}