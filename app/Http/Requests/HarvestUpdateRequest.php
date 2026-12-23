<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HarvestUpdateRequest extends FormRequest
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
            'harvest_date' => ['required', 'date'],
            'quantity_kg' => ['required', 'numeric', 'between:-99999999.99,99999999.99'],
            'parcel_id' => ['required', 'integer', 'exists:parcels,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
