<?php

namespace App\Http\Requests\Appointment;

use App\Rules\BelongsToCompany;
use Illuminate\Foundation\Http\FormRequest;

class StoreAppointmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'client_id' => ['required', 'integer', new BelongsToCompany('clients')],
            'employee_id' => ['required', 'integer', new BelongsToCompany('employees')],
            'service_id' => ['required', 'integer', new BelongsToCompany('services')],
            'starts_at' => ['required', 'date', 'after:now'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
