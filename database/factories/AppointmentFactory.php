<?php

namespace Database\Factories;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Appointment> */
class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        $starts = fake()->dateTimeBetween('+1 day', '+7 days');

        return [
            'company_id' => Company::factory(),
            'client_id' => Client::factory(),
            'employee_id' => Employee::factory(),
            'service_id' => Service::factory(),
            'starts_at' => $starts,
            'ends_at' => (clone $starts)->modify('+30 minutes'),
            'status' => AppointmentStatus::Scheduled,
            'price' => fake()->randomFloat(2, 30, 200),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
