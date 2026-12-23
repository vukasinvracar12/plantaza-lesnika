<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HarvestUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'parcel_id' => ['required', 'integer', 'exists:parcels,id'],
            'harvest_date' => ['required', 'date'],
            'quantity_kg' => ['required', 'numeric', 'gt:0', 'max:99999999.99'],
        ];
    }

    public function messages(): array
    {
        return [
            'parcel_id.required' => 'Izaberite parcelu.',
            'harvest_date.required' => 'Unesite datum berbe.',
            'quantity_kg.required' => 'Unesite ubranu količinu.',
            'quantity_kg.gt' => 'Količina mora biti veća od 0.',
        ];
    }
}
