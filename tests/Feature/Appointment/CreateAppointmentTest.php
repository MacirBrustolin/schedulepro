<?php

use App\Enums\Role;
use App\Models\Client;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Service;
use App\Models\User;
use App\Models\WorkingHour;
use Laravel\Sanctum\Sanctum;

it('creates an appointment for an available slot', function () {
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

    $date = now()->next('Monday')->setTime(10, 0);
    WorkingHour::query()->create([
        'employee_id' => $employee->id,
        'day_of_week' => (int) $date->dayOfWeek,
        'start_time' => '09:00',
        'end_time' => '18:00',
        'is_active' => true,
    ]);

    $service = Service::factory()->create([
        'company_id' => $company->id,
        'duration_minutes' => 30,
        'price' => 50,
    ]);
    $employee->services()->attach($service->id);

    $client = Client::factory()->create(['company_id' => $company->id]);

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
