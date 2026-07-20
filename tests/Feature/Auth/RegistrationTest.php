<?php

use App\Models\User;

it('registers a company and owner', function () {
    $response = $this->postJson('/api/v1/auth/register', [
        'name' => 'Maria Owner',
        'email' => 'maria@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'company_name' => 'Clinica Maria',
        'phone' => '11999999999',
    ]);

    $response->assertCreated()
        ->assertJsonStructure(['token', 'user' => ['id', 'email', 'role'], 'company' => ['id', 'name']]);

    expect(User::query()->where('email', 'maria@example.com')->exists())->toBeTrue();
});
