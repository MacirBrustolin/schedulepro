<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Payment */
class PaymentResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'appointment_id' => $this->appointment_id,
            'amount' => $this->amount,
            'method' => $this->method instanceof \BackedEnum ? $this->method->value : $this->method,
            'status' => $this->status instanceof \BackedEnum ? $this->status->value : $this->status,
            'external_id' => $this->external_id,
            'paid_at' => $this->paid_at,
            'created_at' => $this->created_at,
        ];
    }
}
