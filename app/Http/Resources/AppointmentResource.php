<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Appointment */
class AppointmentResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'company_id' => $this->company_id,
            'client_id' => $this->client_id,
            'employee_id' => $this->employee_id,
            'service_id' => $this->service_id,
            'starts_at' => $this->starts_at?->toIso8601String(),
            'ends_at' => $this->ends_at?->toIso8601String(),
            'status' => $this->status?->value,
            'notes' => $this->notes,
            'price' => $this->price,
            'cancelled_at' => $this->cancelled_at?->toIso8601String(),
            'cancellation_reason' => $this->cancellation_reason,
            'client' => ClientResource::make($this->whenLoaded('client')),
            'employee' => EmployeeResource::make($this->whenLoaded('employee')),
            'service' => ServiceResource::make($this->whenLoaded('service')),
            'created_at' => $this->created_at,
        ];
    }
}
