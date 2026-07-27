<?php

use App\Models\Appointment;
use App\Models\Client;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Service;
use Laravel\Sanctum\Sanctum;

it('rejects appointment creation with resources from another company', function () {
    $companyA = Company::factory()->create();
    $companyB = Company::factory()->create();

    $ownerA = createCompanyOwner($companyA);

    $clientB = Client::factory()->create(['company_id' => $companyB->id]);
    $employeeB = Employee::factory()->create(['company_id' => $companyB->id]);
    $serviceB = Service::factory()->create(['company_id' => $companyB->id]);

    Sanctum::actingAs($ownerA);

    $response = $this->postJson('/api/v1/appointments', [
        'client_id' => $clientB->id,
        'employee_id' => $employeeB->id,
        'service_id' => $serviceB->id,
        'starts_at' => now()->addDay()->format('Y-m-d H:i:s'),
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['client_id', 'employee_id', 'service_id']);
});

it('returns 404 when accessing an appointment from another company', function () {
    $companyA = Company::factory()->create();
    $companyB = Company::factory()->create();

    $ownerA = createCompanyOwner($companyA);

    $clientB = Client::factory()->create(['company_id' => $companyB->id]);
    $employeeB = Employee::factory()->create(['company_id' => $companyB->id]);
    $serviceB = Service::factory()->create(['company_id' => $companyB->id]);
    $appointmentB = Appointment::factory()->create([
        'company_id' => $companyB->id,
        'client_id' => $clientB->id,
        'employee_id' => $employeeB->id,
        'service_id' => $serviceB->id,
    ]);

    Sanctum::actingAs($ownerA);

    $this->getJson("/api/v1/appointments/{$appointmentB->id}")
        ->assertNotFound();
});

it('returns 404 when accessing an employee from another company', function () {
    $companyA = Company::factory()->create();
    $companyB = Company::factory()->create();

    $ownerA = createCompanyOwner($companyA);
    $employeeB = Employee::factory()->create(['company_id' => $companyB->id]);

    Sanctum::actingAs($ownerA);

    $this->getJson("/api/v1/employees/{$employeeB->id}")
        ->assertNotFound();
});

it('rejects availability lookup for an employee from another company', function () {
    $companyA = Company::factory()->create();
    $companyB = Company::factory()->create();

    $ownerA = createCompanyOwner($companyA);
    $employeeB = Employee::factory()->create(['company_id' => $companyB->id]);
    $serviceA = Service::factory()->create(['company_id' => $companyA->id]);

    Sanctum::actingAs($ownerA);

    $response = $this->getJson('/api/v1/availability?'.http_build_query([
        'employee_id' => $employeeB->id,
        'service_id' => $serviceA->id,
        'date' => now()->addDay()->toDateString(),
    ]));

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['employee_id']);
});

it('rejects availability lookup for a service from another company', function () {
    $companyA = Company::factory()->create();
    $companyB = Company::factory()->create();

    $ownerA = createCompanyOwner($companyA);
    $employeeA = Employee::factory()->create(['company_id' => $companyA->id]);
    $serviceB = Service::factory()->create(['company_id' => $companyB->id]);

    Sanctum::actingAs($ownerA);

    $response = $this->getJson('/api/v1/availability?'.http_build_query([
        'employee_id' => $employeeA->id,
        'service_id' => $serviceB->id,
        'date' => now()->addDay()->toDateString(),
    ]));

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['service_id']);
});

it('rejects employee service assignment from another company', function () {
    $companyA = Company::factory()->create();
    $companyB = Company::factory()->create();

    $ownerA = createCompanyOwner($companyA);
    $serviceB = Service::factory()->create(['company_id' => $companyB->id]);

    Sanctum::actingAs($ownerA);

    $response = $this->postJson('/api/v1/employees', [
        'name' => 'New Employee',
        'email' => 'employee@example.com',
        'service_ids' => [$serviceB->id],
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors(['service_ids.0']);
});
