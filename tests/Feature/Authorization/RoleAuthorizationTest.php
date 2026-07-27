<?php

use App\Enums\Role;
use App\Models\Client;
use App\Models\Company;
use Laravel\Sanctum\Sanctum;

it('allows employees to create clients but not delete them', function () {
    $company = Company::factory()->create();
    $employee = createCompanyUser($company, Role::Employee);

    actingAsCompanyOwner($company);

    $create = $this->postJson('/api/v1/clients', [
        'name' => 'Client One',
        'email' => 'client@example.com',
    ])->assertCreated();

    $clientId = $create->json('data.id');

    Sanctum::actingAs($employee);

    $this->putJson("/api/v1/clients/{$clientId}", [
        'name' => 'Client Updated',
    ])->assertOk();

    $this->deleteJson("/api/v1/clients/{$clientId}")
        ->assertForbidden();
});

it('allows only owners and admins to delete services', function () {
    $company = Company::factory()->create();
    $owner = createCompanyOwner($company);
    $employee = createCompanyUser($company, Role::Employee);

    Sanctum::actingAs($owner);

    $serviceId = $this->postJson('/api/v1/services', [
        'name' => 'Beard Trim',
        'duration_minutes' => 20,
        'price' => 35,
    ])->json('data.id');

    Sanctum::actingAs($employee);

    $this->deleteJson("/api/v1/services/{$serviceId}")
        ->assertForbidden();
});

it('allows only owners and admins to delete appointments', function () {
    $company = Company::factory()->create();
    $owner = createCompanyOwner($company);
    $employee = createCompanyUser($company, Role::Employee);
    $appointment = createAppointment($company);

    Sanctum::actingAs($employee);

    $this->deleteJson("/api/v1/appointments/{$appointment->id}")
        ->assertForbidden();
});

it('allows admins to delete clients in their company', function () {
    $company = Company::factory()->create();
    $admin = createCompanyUser($company, Role::Admin);
    $client = Client::factory()->create(['company_id' => $company->id]);

    Sanctum::actingAs($admin);

    $this->deleteJson("/api/v1/clients/{$client->id}")
        ->assertNoContent();
});
