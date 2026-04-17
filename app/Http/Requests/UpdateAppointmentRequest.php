<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $appointment = $this->route('appointment');

        return $this->user()?->can('update', $appointment) ?? false;
    }

    public function rules(): array
    {
        $user = $this->user();
        $statusRule = $user?->role === UserRole::Patient
            ? 'in:pending,cancelled'
            : 'in:pending,confirmed,completed,cancelled';

        return [
            'doctor_id' => ['sometimes', 'required', 'exists:doctors,id'],
            'appointment_date' => ['sometimes', 'required', 'date'],
            'reason' => ['sometimes', 'required', 'string', 'max:255'],
            'symptoms' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'status' => ['required', $statusRule],
        ];
    }
}
