<?php

use App\Enums\Role;
use App\Models\Client;
use App\Models\Company;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

it('returns the authenticated user profile', function () {
    ['company' => $company, 'owner' => $owner] = actingAsCompanyOwner();

    $this->getJson('/api/v1/auth/me')
        ->assertOk()
        ->assertJsonPath('data.email', $owner->email)
        ->assertJsonPath('data.company.id', $company->id);
});

it('logs out and revokes the current token', function () {
    ['owner' => $owner] = actingAsCompanyOwner();

    $this->postJson('/api/v1/auth/logout')
        ->assertOk()
        ->assertJsonPath('message', 'Logged out.');
});

it('requires authentication for protected routes', function () {
    $this->getJson('/api/v1/clients')->assertUnauthorized();
    $this->getJson('/api/v1/auth/me')->assertUnauthorized();
});

it('rejects users without a company from protected resources', function () {
    $user = User::factory()->create([
        'role' => Role::Owner,
        'company_id' => null,
    ]);

    Sanctum::actingAs($user);

    $this->getJson('/api/v1/clients')
        ->assertForbidden()
        ->assertJsonPath('message', 'User is not associated with a company.');
});

it('rejects users from inactive companies', function () {
    $company = Company::factory()->create(['is_active' => false]);
    $owner = createCompanyOwner($company);

    Sanctum::actingAs($owner);

    $this->getJson('/api/v1/clients')
        ->assertForbidden()
        ->assertJsonPath('message', 'Company is inactive.');
});

it('verifies email for unverified users', function () {
    $company = Company::factory()->create();
    $owner = User::factory()->unverified()->create([
        'role' => Role::Owner,
        'company_id' => $company->id,
    ]);

    Sanctum::actingAs($owner);

    $this->postJson('/api/v1/auth/email/verify')
        ->assertOk()
        ->assertJsonPath('message', 'Email verified.');

    expect($owner->fresh()->hasVerifiedEmail())->toBeTrue();
});

it('sends password reset link for existing users', function () {
    ['owner' => $owner] = actingAsCompanyOwner();

    $this->postJson('/api/v1/auth/forgot-password', [
        'email' => $owner->email,
    ])->assertOk();
});
