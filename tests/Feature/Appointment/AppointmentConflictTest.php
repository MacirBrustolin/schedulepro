<?php

use App\Enums\Role;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Service;
use App\Models\User;
use App\Models\WorkingHour;
use Laravel\Sanctum\Sanctum;

it('rejects overlapping appointment for the same employee', function () {
    $company = Company::factory()->create();
    ['owner' => $owner, 'employee' => $employee, 'service' => $service, 'client' => $client, 'date' => $date] = setupBookableSlot($company);

    Sanctum::actingAs($owner);

    $payload = [
        'client_id' => $client->id,
        'employee_id' => $employee->id,
        'service_id' => $service->id,
        'starts_at' => $date->format('Y-m-d H:i:s'),
    ];

    $this->postJson('/api/v1/appointments', $payload)->assertCreated();

    $this->postJson('/api/v1/appointments', $payload)
        ->assertUnprocessable()
        ->assertJsonPath('error', 'appointment_conflict');
});

it('allows adjacent appointments that do not overlap', function () {
    $company = Company::factory()->create();
    ['owner' => $owner, 'employee' => $employee, 'service' => $service, 'client' => $client, 'date' => $date] = setupBookableSlot($company);

    Sanctum::actingAs($owner);

    $this->postJson('/api/v1/appointments', [
        'client_id' => $client->id,
        'employee_id' => $employee->id,
        'service_id' => $service->id,
        'starts_at' => $date->format('Y-m-d H:i:s'),
    ])->assertCreated();

    $this->postJson('/api/v1/appointments', [
        'client_id' => $client->id,
        'employee_id' => $employee->id,
        'service_id' => $service->id,
        'starts_at' => $date->copy()->addMinutes(30)->format('Y-m-d H:i:s'),
    ])->assertCreated();
});

it('allows rebooking a slot after the previous appointment is cancelled', function () {
    $company = Company::factory()->create();
    ['owner' => $owner, 'employee' => $employee, 'service' => $service, 'client' => $client, 'date' => $date] = setupBookableSlot($company);

    Sanctum::actingAs($owner);

    $payload = [
        'client_id' => $client->id,
        'employee_id' => $employee->id,
        'service_id' => $service->id,
        'starts_at' => $date->format('Y-m-d H:i:s'),
    ];

    $first = $this->postJson('/api/v1/appointments', $payload)->assertCreated();
    $appointmentId = $first->json('data.id');

    $this->postJson("/api/v1/appointments/{$appointmentId}/cancel", [
        'cancellation_reason' => 'Client rescheduled',
    ])->assertOk();

    $this->postJson('/api/v1/appointments', $payload)->assertCreated();
});
