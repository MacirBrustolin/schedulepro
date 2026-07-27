<?php

use App\Models\Company;
use Laravel\Sanctum\Sanctum;

it('creates an appointment for an available slot', function () {
    $company = Company::factory()->create();
    ['owner' => $owner, 'employee' => $employee, 'service' => $service, 'client' => $client, 'date' => $date] = setupBookableSlot($company);

    Sanctum::actingAs($owner);

    $response = $this->postJson('/api/v1/appointments', [
        'client_id' => $client->id,
        'employee_id' => $employee->id,
        'service_id' => $service->id,
        'starts_at' => $date->format('Y-m-d H:i:s'),
        'notes' => 'Primeira visita',
    ]);

    $response->assertCreated()
        ->assertJsonPath('data.status', 'scheduled')
        ->assertJsonPath('data.client_id', $client->id);
});
