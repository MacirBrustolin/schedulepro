<?php

use App\Models\Employee;

it('manages working hours for an employee', function () {
    ['company' => $company] = actingAsCompanyOwner();

    $employee = Employee::factory()->create(['company_id' => $company->id]);

    $create = $this->postJson("/api/v1/employees/{$employee->id}/working-hours", [
        'day_of_week' => 1,
        'start_time' => '09:00',
        'end_time' => '17:00',
        'is_active' => true,
    ])->assertCreated();

    $workingHourId = $create->json('data.id');

    $this->getJson("/api/v1/employees/{$employee->id}/working-hours")
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $response = $this->putJson("/api/v1/employees/{$employee->id}/working-hours/{$workingHourId}", [
        'start_time' => '10:00',
        'end_time' => '18:00',
    ])->assertOk();

    expect($response->json('data.start_time'))->toContain('10:00')
        ->and($response->json('data.end_time'))->toContain('18:00');

    $this->deleteJson("/api/v1/employees/{$employee->id}/working-hours/{$workingHourId}")
        ->assertNoContent();
});

it('validates working hour payload', function () {
    ['company' => $company] = actingAsCompanyOwner();
    $employee = Employee::factory()->create(['company_id' => $company->id]);

    $this->postJson("/api/v1/employees/{$employee->id}/working-hours", [
        'day_of_week' => 9,
        'start_time' => '18:00',
        'end_time' => '09:00',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['day_of_week', 'end_time']);
});

it('returns 404 when working hour does not belong to employee', function () {
    ['company' => $company] = actingAsCompanyOwner();

    $employeeA = Employee::factory()->create(['company_id' => $company->id]);
    $employeeB = Employee::factory()->create(['company_id' => $company->id]);

    $workingHour = $employeeB->workingHours()->create([
        'day_of_week' => 2,
        'start_time' => '09:00',
        'end_time' => '17:00',
        'is_active' => true,
    ]);

    $this->putJson("/api/v1/employees/{$employeeA->id}/working-hours/{$workingHour->id}", [
        'start_time' => '10:00',
    ])->assertNotFound();
});
