<?php

namespace App\DTO;

use Spatie\LaravelData\Data;

class CreateAppointmentData extends Data
{
    public function __construct(
        public int $client_id,
        public int $employee_id,
        public int $service_id,
        public string $starts_at,
        public ?string $notes = null,
    ) {}
}
