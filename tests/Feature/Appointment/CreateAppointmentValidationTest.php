<?php

use App\Models\Company;
use Laravel\Sanctum\Sanctum;

it('rejects appointment creation outside working hours', function () {
    $company = Company::factory()->create();
    ['owner' => $owner, 'employee' => $employee, 'service' => $service, 'client' => $client, 'date' => $date] = setupBookableSlot($company);

    Sanctum::actingAs($owner);

    $this->postJson('/api/v1/appointments', [
        'client_id' => $client->id,
        'employee_id' => $employee->id,
        'service_id' => $service->id,
        'starts_at' => $date->copy()->setTime(7, 0)->format('Y-m-d H:i:s'),
    ])
        ->assertUnprocessable()
        ->assertJsonPath('error', 'slot_unavailable');
});

it('rejects appointment creation in the past', function () {
    $company = Company::factory()->create();
    ['owner' => $owner, 'employee' => $employee, 'service' => $service, 'client' => $client] = setupBookableSlot($company);

    Sanctum::actingAs($owner);

    $this->postJson('/api/v1/appointments', [
        'client_id' => $client->id,
        'employee_id' => $employee->id,
        'service_id' => $service->id,
        'starts_at' => now()->subHour()->format('Y-m-d H:i:s'),
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['starts_at']);
});

it('validates required appointment fields', function () {
    actingAsCompanyOwner();

    $this->postJson('/api/v1/appointments', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['client_id', 'employee_id', 'service_id', 'starts_at']);
});
