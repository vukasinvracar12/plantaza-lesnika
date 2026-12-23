<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExpenseUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'expense_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
            'description' => ['nullable', 'string', 'max:255'],
            'status' => ['sometimes', 'in:unet,obracunat'],
            'expense_category_id' => ['required', 'integer', 'exists:expense_categories,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'amount.gt' => 'Iznos mora biti veći od 0.',
            'amount.required' => 'Unesite iznos troška.',
            'expense_date.required' => 'Unesite datum troška.',
            'expense_category_id.required' => 'Izaberite kategoriju.',
        ];
    }
}
