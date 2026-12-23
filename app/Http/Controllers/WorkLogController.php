<?php

namespace App\Http\Controllers;

use App\Models\Parcel;
use App\Models\WorkLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkLogController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // radnik vidi samo svoje radove, vlasnik vidi sve
        if ($user->role == 'radnik') {
            $workLogs = WorkLog::where('user_id', $user->id)->orderBy('work_date', 'desc')->get();
        } else {
            $workLogs = WorkLog::orderBy('work_date', 'desc')->get();
        }

        return view('workLog.index', [
            'workLogs' => $workLogs,
        ]);
    }

    public function create(): View
    {
        return view('workLog.create', [
            'parcels' => Parcel::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'parcel_id' => ['required', 'integer', 'exists:parcels,id'],
            'work_date' => ['required', 'date'],
            'work_type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'parcel_id.required' => 'Izaberite parcelu.',
            'work_date.required' => 'Unesite datum.',
            'work_type.required' => 'Unesite vrstu rada.',
        ]);

        $data['user_id'] = $request->user()->id;

        WorkLog::create($data);

        return redirect()->route('work-logs.index')
            ->with('success', 'Rad je sačuvan.');
    }

    public function show(WorkLog $workLog): View
    {
        return view('workLog.show', [
            'workLog' => $workLog,
        ]);
    }

    public function edit(WorkLog $workLog): View
    {
        return view('workLog.edit', [
            'workLog' => $workLog,
            'parcels' => Parcel::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, WorkLog $workLog): RedirectResponse
    {
        $data = $request->validate([
            'parcel_id' => ['required', 'integer', 'exists:parcels,id'],
            'work_date' => ['required', 'date'],
            'work_type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'parcel_id.required' => 'Izaberite parcelu.',
            'work_date.required' => 'Unesite datum.',
            'work_type.required' => 'Unesite vrstu rada.',
        ]);

        $workLog->update($data);

        return redirect()->route('work-logs.index')
            ->with('success', 'Rad je izmenjen.');
    }

    public function destroy(WorkLog $workLog): RedirectResponse
    {
        $workLog->delete();

        return redirect()->route('work-logs.index')
            ->with('success', 'Rad je obrisan.');
    }
}
