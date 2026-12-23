<?php

namespace App\Http\Controllers;

use App\Http\Requests\HarvestStoreRequest;
use App\Http\Requests\HarvestUpdateRequest;
use App\Models\Harvest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HarvestController extends Controller
{
    public function index(Request $request): Response
    {
        $harvests = Harvest::all();

        return view('harvest.index', [
            'harvests' => $harvests,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('harvest.create');
    }

    public function store(HarvestStoreRequest $request): Response
    {
        $harvest = Harvest::create($request->validated());

        $request->session()->flash('harvest.id', $harvest->id);

        return redirect()->route('harvests.index');
    }

    public function show(Request $request, Harvest $harvest): Response
    {
        return view('harvest.show', [
            'harvest' => $harvest,
        ]);
    }

    public function edit(Request $request, Harvest $harvest): Response
    {
        return view('harvest.edit', [
            'harvest' => $harvest,
        ]);
    }

    public function update(HarvestUpdateRequest $request, Harvest $harvest): Response
    {
        $harvest->update($request->validated());

        $request->session()->flash('harvest.id', $harvest->id);

        return redirect()->route('harvests.index');
    }

    public function destroy(Request $request, Harvest $harvest): Response
    {
        $harvest->delete();

        return redirect()->route('harvests.index');
    }
}
