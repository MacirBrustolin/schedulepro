<?php

namespace Database\Factories;

use App\Enums\Role;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'phone' => fake()->optional()->numerify('(##) #####-####'),
            'role' => Role::Owner,
            'company_id' => null,
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn () => ['email_verified_at' => null]);
    }

    public function owner(?Company $company = null): static
    {
        return $this->state(fn () => [
            'role' => Role::Owner,
            'company_id' => $company?->id ?? Company::factory(),
        ]);
    }

    public function employee(?Company $company = null): static
    {
        return $this->state(fn () => [
            'role' => Role::Employee,
            'company_id' => $company?->id ?? Company::factory(),
        ]);
    }
}
