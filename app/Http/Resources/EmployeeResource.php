<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin \App\Models\Employee */
class EmployeeResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'user_id' => $this->user_id,
            'title' => $this->title,
            'bio' => $this->bio,
            'color' => $this->color,
            'is_active' => $this->is_active,
            'user' => UserResource::make($this->whenLoaded('user')),
            'services' => ServiceResource::collection($this->whenLoaded('services')),
            'working_hours' => WorkingHourResource::collection($this->whenLoaded('workingHours')),
            'created_at' => $this->created_at,
        ];
    }
}
