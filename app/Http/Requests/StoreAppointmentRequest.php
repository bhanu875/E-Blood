<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hospital_id' => 'required|exists:hospitals,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'time_slot' => 'required|string|in:08:00,09:00,10:00,11:00,12:00,13:00,14:00,15:00,16:00,17:00',
            'blood_request_id' => 'nullable|exists:blood_requests,id',
            'notes' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'time_slot.in' => 'Please select a valid time slot between 8:00 AM and 5:00 PM.',
        ];
    }
}
