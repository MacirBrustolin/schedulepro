<?php

use App\Models\Service;

it('creates and lists employees with assigned services', function () {
    ['company' => $company] = actingAsCompanyOwner();

    $service = Service::factory()->create(['company_id' => $company->id]);

    $create = $this->postJson('/api/v1/employees', [
        'name' => 'Carla Mendes',
        'email' => 'carla@example.com',
        'title' => 'Stylist',
        'service_ids' => [$service->id],
    ])->assertCreated();

    $employeeId = $create->json('data.id');

    $this->getJson('/api/v1/employees')
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $this->getJson("/api/v1/employees/{$employeeId}")
        ->assertOk()
        ->assertJsonPath('data.title', 'Stylist');
});

it('updates and deletes an employee', function () {
    ['company' => $company] = actingAsCompanyOwner();

    $create = $this->postJson('/api/v1/employees', [
        'name' => 'Diego Alves',
        'email' => 'diego@example.com',
    ])->assertCreated();

    $employeeId = $create->json('data.id');

    $this->putJson("/api/v1/employees/{$employeeId}", [
        'title' => 'Senior Barber',
        'is_active' => false,
    ])
        ->assertOk()
        ->assertJsonPath('data.title', 'Senior Barber')
        ->assertJsonPath('data.is_active', false);

    $this->deleteJson("/api/v1/employees/{$employeeId}")
        ->assertNoContent();
});

it('validates employee creation payload', function () {
    actingAsCompanyOwner();

    $this->postJson('/api/v1/employees', [
        'name' => '',
        'email' => 'not-an-email',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email']);
});
