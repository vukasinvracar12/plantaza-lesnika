<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    // samo vlasnik sme da koristi API za troskove
    private function samoVlasnik(Request $request): void
    {
        if ($request->user()->role != 'vlasnik') {
            abort(403, 'Samo vlasnik sme da radi sa troškovima.');
        }
    }

    public function index(Request $request): JsonResponse
    {
        $this->samoVlasnik($request);

        $expenses = Expense::orderBy('expense_date', 'desc')->get();

        return response()->json($expenses);
    }

    public function show(Request $request, Expense $expense): JsonResponse
    {
        $this->samoVlasnik($request);

        return response()->json($expense);
    }

    public function store(Request $request): JsonResponse
    {
        $this->samoVlasnik($request);

        $data = $request->validate([
            'expense_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'description' => ['nullable', 'string', 'max:255'],
            'expense_category_id' => ['required', 'integer', 'exists:expense_categories,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $expense = Expense::create($data);

        return response()->json($expense, 201);
    }

    public function update(Request $request, Expense $expense): JsonResponse
    {
        $this->samoVlasnik($request);

        $data = $request->validate([
            'expense_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'description' => ['nullable', 'string', 'max:255'],
            'expense_category_id' => ['required', 'integer', 'exists:expense_categories,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $expense->update($data);

        return response()->json($expense);
    }

    public function destroy(Request $request, Expense $expense): JsonResponse
    {
        $this->samoVlasnik($request);

        $expense->delete();

        return response()->json(['message' => 'Trošak je obrisan.']);
    }
}
