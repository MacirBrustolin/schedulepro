<?php

use App\Models\Client;
use App\Models\Company;
use App\Rules\BelongsToCompany;
use Illuminate\Support\Facades\Validator;

it('accepts records that belong to the authenticated company', function () {
    $company = Company::factory()->create();
    $owner = createCompanyOwner($company);
    $client = Client::factory()->create(['company_id' => $company->id]);

    $this->actingAs($owner);

    $validator = Validator::make(
        ['client_id' => $client->id],
        ['client_id' => ['required', 'integer', new BelongsToCompany('clients')]],
    );

    expect($validator->passes())->toBeTrue();
});

it('rejects records from another company', function () {
    $companyA = Company::factory()->create();
    $companyB = Company::factory()->create();
    $ownerA = createCompanyOwner($companyA);
    $foreignClient = Client::factory()->create(['company_id' => $companyB->id]);

    $this->actingAs($ownerA);

    $validator = Validator::make(
        ['client_id' => $foreignClient->id],
        ['client_id' => ['required', 'integer', new BelongsToCompany('clients')]],
    );

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has('client_id'))->toBeTrue();
});

it('rejects soft deleted records', function () {
    $company = Company::factory()->create();
    $owner = createCompanyOwner($company);
    $client = Client::factory()->create(['company_id' => $company->id]);
    $client->delete();

    $this->actingAs($owner);

    $validator = Validator::make(
        ['client_id' => $client->id],
        ['client_id' => ['required', 'integer', new BelongsToCompany('clients')]],
    );

    expect($validator->fails())->toBeTrue();
});
