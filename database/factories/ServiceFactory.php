<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Service> */
class ServiceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'name' => fake()->randomElement(['Corte', 'Barba', 'Consulta', 'Massagem', 'Revisão']),
            'description' => fake()->sentence(),
            'duration_minutes' => fake()->randomElement([30, 45, 60]),
            'price' => fake()->randomFloat(2, 30, 250),
            'color' => fake()->hexColor(),
            'category' => fake()->randomElement(['Beleza', 'Saúde', 'Outros']),
            'is_active' => true,
        ];
    }
}
