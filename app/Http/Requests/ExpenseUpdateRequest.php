<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExpenseUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'expense_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'between:-99999999.99,99999999.99'],
            'description' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'string', 'max:20'],
            'expense_category_id' => ['required', 'integer', 'exists:expense_categories,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
