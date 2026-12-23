<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkLogStoreRequest;
use App\Http\Requests\WorkLogUpdateRequest;
use App\Models\WorkLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkLogController extends Controller
{
    public function index(Request $request): Response
    {
        $workLogs = WorkLog::all();

        return view('workLog.index', [
            'workLogs' => $workLogs,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('workLog.create');
    }

    public function store(WorkLogStoreRequest $request): Response
    {
        $workLog = WorkLog::create($request->validated());

        $request->session()->flash('workLog.id', $workLog->id);

        return redirect()->route('workLogs.index');
    }

    public function show(Request $request, WorkLog $workLog): Response
    {
        return view('workLog.show', [
            'workLog' => $workLog,
        ]);
    }

    public function edit(Request $request, WorkLog $workLog): Response
    {
        return view('workLog.edit', [
            'workLog' => $workLog,
        ]);
    }

    public function update(WorkLogUpdateRequest $request, WorkLog $workLog): Response
    {
        $workLog->update($request->validated());

        $request->session()->flash('workLog.id', $workLog->id);

        return redirect()->route('workLogs.index');
    }

    public function destroy(Request $request, WorkLog $workLog): Response
    {
        $workLog->delete();

        return redirect()->route('workLogs.index');
    }
}
