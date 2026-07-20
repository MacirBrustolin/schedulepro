<?php

use App\Enums\Role;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Service;
use App\Models\User;
use App\Models\WorkingHour;
use Laravel\Sanctum\Sanctum;

it('returns available slots for an employee', function () {
    $company = Company::factory()->create();
    $owner = User::factory()->create([
        'role' => Role::Owner,
        'company_id' => $company->id,
    ]);
    $employeeUser = User::factory()->create([
        'role' => Role::Employee,
        'company_id' => $company->id,
    ]);
    $employee = Employee::factory()->create([
        'company_id' => $company->id,
        'user_id' => $employeeUser->id,
    ]);

    $date = now()->next('Tuesday');
    WorkingHour::query()->create([
        'employee_id' => $employee->id,
        'day_of_week' => (int) $date->dayOfWeek,
        'start_time' => '09:00',
        'end_time' => '12:00',
        'is_active' => true,
    ]);

    $service = Service::factory()->create([
        'company_id' => $company->id,
        'duration_minutes' => 60,
    ]);

    Sanctum::actingAs($owner);

    $response = $this->getJson('/api/v1/availability?'.http_build_query([
        'employee_id' => $employee->id,
        'service_id' => $service->id,
        'date' => $date->toDateString(),
    ]));

    $response->assertOk()->assertJsonStructure(['data']);
    expect($response->json('data'))->not->toBeEmpty();
});
