<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExpenseCategoryStoreRequest;
use App\Http\Requests\ExpenseCategoryUpdateRequest;
use App\Models\ExpenseCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseCategoryController extends Controller
{
    public function index(Request $request): Response
    {
        $expenseCategories = ExpenseCategory::all();

        return view('expenseCategory.index', [
            'expenseCategories' => $expenseCategories,
        ]);
    }

    public function create(Request $request): Response
    {
        return view('expenseCategory.create');
    }

    public function store(ExpenseCategoryStoreRequest $request): Response
    {
        $expenseCategory = ExpenseCategory::create($request->validated());

        $request->session()->flash('expenseCategory.id', $expenseCategory->id);

        return redirect()->route('expenseCategories.index');
    }

    public function show(Request $request, ExpenseCategory $expenseCategory): Response
    {
        return view('expenseCategory.show', [
            'expenseCategory' => $expenseCategory,
        ]);
    }

    public function edit(Request $request, ExpenseCategory $expenseCategory): Response
    {
        return view('expenseCategory.edit', [
            'expenseCategory' => $expenseCategory,
        ]);
    }

    public function update(ExpenseCategoryUpdateRequest $request, ExpenseCategory $expenseCategory): Response
    {
        $expenseCategory->update($request->validated());

        $request->session()->flash('expenseCategory.id', $expenseCategory->id);

        return redirect()->route('expenseCategories.index');
    }

    public function destroy(Request $request, ExpenseCategory $expenseCategory): Response
    {
        $expenseCategory->delete();

        return redirect()->route('expenseCategories.index');
    }
}
