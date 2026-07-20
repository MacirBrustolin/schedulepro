<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Employee> */
class EmployeeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'user_id' => User::factory()->employee(),
            'title' => fake()->jobTitle(),
            'bio' => fake()->optional()->sentence(),
            'color' => fake()->hexColor(),
            'is_active' => true,
        ];
    }

    public function configure(): static
    {
        return $this->afterMaking(function (Employee $employee) {
            if ($employee->company_id && $employee->user_id) {
                $employee->user()->update(['company_id' => $employee->company_id]);
            }
        })->afterCreating(function (Employee $employee) {
            $employee->user()->update(['company_id' => $employee->company_id]);
        });
    }
}
