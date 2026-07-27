<?php

namespace App\Http\Requests\Availability;

use App\Rules\BelongsToCompany;
use Illuminate\Foundation\Http\FormRequest;

class AvailabilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'employee_id' => ['required', 'integer', new BelongsToCompany('employees')],
            'service_id' => ['required', 'integer', new BelongsToCompany('services')],
            'date' => ['required', 'date'],
        ];
    }
}
