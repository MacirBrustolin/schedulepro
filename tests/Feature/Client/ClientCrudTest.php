<?php

it('lists clients for the authenticated company', function () {
    ['company' => $company] = actingAsCompanyOwner();

    $this->postJson('/api/v1/clients', [
        'name' => 'Ana Silva',
        'email' => 'ana@example.com',
        'phone' => '11999990000',
    ])->assertCreated();

    $this->getJson('/api/v1/clients')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.email', 'ana@example.com');
});

it('shows updates and deletes a client', function () {
    ['company' => $company] = actingAsCompanyOwner();

    $create = $this->postJson('/api/v1/clients', [
        'name' => 'Bruno Costa',
        'email' => 'bruno@example.com',
    ])->assertCreated();

    $clientId = $create->json('data.id');

    $this->getJson("/api/v1/clients/{$clientId}")
        ->assertOk()
        ->assertJsonPath('data.name', 'Bruno Costa');

    $this->putJson("/api/v1/clients/{$clientId}", [
        'name' => 'Bruno Costa Jr.',
        'phone' => '11988887777',
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Bruno Costa Jr.')
        ->assertJsonPath('data.phone', '11988887777');

    $this->deleteJson("/api/v1/clients/{$clientId}")
        ->assertNoContent();

    $this->getJson("/api/v1/clients/{$clientId}")
        ->assertNotFound();
});

it('validates client creation payload', function () {
    actingAsCompanyOwner();

    $this->postJson('/api/v1/clients', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email']);
});
