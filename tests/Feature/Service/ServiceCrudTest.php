<?php

it('manages services for the authenticated company', function () {
    actingAsCompanyOwner();

    $create = $this->postJson('/api/v1/services', [
        'name' => 'Haircut',
        'duration_minutes' => 45,
        'price' => 80,
        'color' => '#FF5733',
    ])->assertCreated();

    $serviceId = $create->json('data.id');

    $this->getJson('/api/v1/services')
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $this->putJson("/api/v1/services/{$serviceId}", [
        'name' => 'Premium Haircut',
        'price' => 95,
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Premium Haircut');

    expect((float) $this->getJson("/api/v1/services/{$serviceId}")->json('data.price'))->toBe(95.0);

    $this->deleteJson("/api/v1/services/{$serviceId}")
        ->assertNoContent();
});

it('validates service creation payload', function () {
    actingAsCompanyOwner();

    $this->postJson('/api/v1/services', [
        'name' => 'Invalid Service',
        'duration_minutes' => 3,
        'price' => -10,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['duration_minutes', 'price']);
});
