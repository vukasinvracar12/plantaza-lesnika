<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseStoreRequest;
use App\Http\Requests\ExpenseUpdateRequest;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    // samo vlasnik sme da radi sa troskovima, radnik dobija gresku 403
    private function samoVlasnik(): void
    {
        if (request()->user()->role != 'vlasnik') {
            abort(403);
        }
    }

    public function index(): View
    {
        $this->samoVlasnik();

        $expenses = Expense::orderBy('expense_date', 'desc')->get();

        return view('expense.index', [
            'expenses' => $expenses,
        ]);
    }

    public function create(): View
    {
        $this->samoVlasnik();

        return view('expense.create', [
            'categories' => ExpenseCategory::orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function store(ExpenseStoreRequest $request): RedirectResponse
    {
        $this->samoVlasnik();

        Expense::create($request->validated());

        return redirect()->route('expenses.index')
            ->with('success', 'Trošak je sačuvan.');
    }

    public function show(Expense $expense): View
    {
        $this->samoVlasnik();

        return view('expense.show', [
            'expense' => $expense,
        ]);
    }

    public function edit(Expense $expense): View
    {
        $this->samoVlasnik();

        return view('expense.edit', [
            'expense' => $expense,
            'categories' => ExpenseCategory::orderBy('name')->get(),
            'users' => User::orderBy('name')->get(),
        ]);
    }

    public function update(ExpenseUpdateRequest $request, Expense $expense): RedirectResponse
    {
        $this->samoVlasnik();

        $expense->update($request->validated());

        return redirect()->route('expenses.index')
            ->with('success', 'Trošak je izmenjen.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $this->samoVlasnik();

        $expense->delete();

        return redirect()->route('expenses.index')
            ->with('success', 'Trošak je obrisan.');
    }
}
