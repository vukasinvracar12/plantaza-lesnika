<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseCategoryController extends Controller
{
    public function index(): View
    {
        return view('expenseCategory.index', [
            'categories' => ExpenseCategory::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('expenseCategory.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ], [
            'name.required' => 'Unesite naziv kategorije.',
        ]);

        ExpenseCategory::create($data);

        return redirect()->route('expense-categories.index')
            ->with('success', 'Kategorija je sačuvana.');
    }

    public function show(ExpenseCategory $expenseCategory): View
    {
        return view('expenseCategory.show', [
            'expenseCategory' => $expenseCategory,
        ]);
    }

    public function edit(ExpenseCategory $expenseCategory): View
    {
        return view('expenseCategory.edit', [
            'expenseCategory' => $expenseCategory,
        ]);
    }

    public function update(Request $request, ExpenseCategory $expenseCategory): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ], [
            'name.required' => 'Unesite naziv kategorije.',
        ]);

        $expenseCategory->update($data);

        return redirect()->route('expense-categories.index')
            ->with('success', 'Kategorija je izmenjena.');
    }

    public function destroy(ExpenseCategory $expenseCategory): RedirectResponse
    {
        $expenseCategory->delete();

        return redirect()->route('expense-categories.index')
            ->with('success', 'Kategorija je obrisana.');
    }
}