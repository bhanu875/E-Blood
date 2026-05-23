<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBloodRequestFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'blood_group' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'units_needed' => 'required|integer|min:1|max:20',
            'urgency' => 'required|in:normal,urgent,critical',
            'patient_name' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'contact_number' => 'nullable|string|max:20',
            'hospital_id' => 'nullable|exists:hospitals,id',
            'is_emergency' => 'boolean',
            'needed_by' => 'nullable|date|after:now',
        ];
    }
}
