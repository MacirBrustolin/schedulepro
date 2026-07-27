<?php

use App\Models\Company;
use Laravel\Sanctum\Sanctum;

it('returns available slots for an employee', function () {
    $company = Company::factory()->create();
    ['owner' => $owner, 'employee' => $employee, 'service' => $service, 'date' => $date] = setupBookableSlot($company);

    Sanctum::actingAs($owner);

    $response = $this->getJson('/api/v1/availability?'.http_build_query([
        'employee_id' => $employee->id,
        'service_id' => $service->id,
        'date' => $date->toDateString(),
    ]));

    $response->assertOk()->assertJsonStructure(['data']);
    expect($response->json('data'))->not->toBeEmpty();
});

it('returns an empty slot list when employee has no working hours', function () {
    $company = Company::factory()->create();
    ['owner' => $owner, 'employee' => $employee, 'service' => $service, 'date' => $date] = setupBookableSlot($company);

    $employee->workingHours()->delete();

    Sanctum::actingAs($owner);

    $this->getJson('/api/v1/availability?'.http_build_query([
        'employee_id' => $employee->id,
        'service_id' => $service->id,
        'date' => $date->toDateString(),
    ]))
        ->assertOk()
        ->assertJsonPath('data', []);
});
