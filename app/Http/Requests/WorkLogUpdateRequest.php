<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WorkLogUpdateRequest extends FormRequest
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
            'work_date' => ['required', 'date'],
            'work_type' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'parcel_id' => ['required', 'integer', 'exists:parcels,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
