<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\User */
class UserResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'avatar' => $this->avatar,
            'role' => $this->role?->value,
            'company_id' => $this->company_id,
            'email_verified_at' => $this->email_verified_at,
            'company' => CompanyResource::make($this->whenLoaded('company')),
            'employee' => EmployeeResource::make($this->whenLoaded('employee')),
            'created_at' => $this->created_at,
        ];
    }
}
