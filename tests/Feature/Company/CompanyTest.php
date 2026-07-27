<?php

use App\Enums\Role;
use App\Models\Company;
use Laravel\Sanctum\Sanctum;

it('shows the authenticated users company', function () {
    ['company' => $company] = actingAsCompanyOwner();

    $this->getJson('/api/v1/company')
        ->assertOk()
        ->assertJsonPath('data.id', $company->id)
        ->assertJsonPath('data.name', $company->name);
});

it('allows owners to update company details', function () {
    ['company' => $company] = actingAsCompanyOwner();

    $this->putJson('/api/v1/company', [
        'name' => 'Updated Clinic Name',
        'timezone' => 'America/Sao_Paulo',
        'settings' => ['booking_window_days' => 30],
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Updated Clinic Name')
        ->assertJsonPath('data.timezone', 'America/Sao_Paulo')
        ->assertJsonPath('data.settings.booking_window_days', 30);
});

it('prevents employees from updating company details', function () {
    $company = Company::factory()->create();
    $employee = createCompanyUser($company, Role::Employee);

    Sanctum::actingAs($employee);

    $this->putJson('/api/v1/company', [
        'name' => 'Should Not Update',
    ])->assertForbidden();
});
