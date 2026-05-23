<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBloodInventoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isHospital();
    }

    public function rules(): array
    {
        return [
            'blood_group' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'units_available' => 'required|integer|max:9999',
            'expiry_date' => 'nullable|date|after:today',
        ];
    }
}
