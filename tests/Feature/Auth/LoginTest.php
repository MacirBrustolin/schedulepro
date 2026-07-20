<?php

use App\Enums\Role;
use App\Models\Company;
use App\Models\User;

it('logs in with valid credentials', function () {
    $company = Company::factory()->create();
    $user = User::factory()->create([
        'email' => 'owner@example.com',
        'password' => 'password',
        'role' => Role::Owner,
        'company_id' => $company->id,
    ]);

    $response = $this->postJson('/api/v1/auth/login', [
        'email' => 'owner@example.com',
        'password' => 'password',
    ]);

    $response->assertOk()
        ->assertJsonStructure(['token', 'user' => ['id', 'email']]);
});

it('rejects invalid credentials', function () {
    $this->postJson('/api/v1/auth/login', [
        'email' => 'nobody@example.com',
        'password' => 'wrong',
    ])->assertStatus(422);
});
