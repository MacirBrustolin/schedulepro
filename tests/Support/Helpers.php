<?php

use App\Enums\AppointmentStatus;
use App\Enums\Role;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Service;
use App\Models\User;
use App\Models\WorkingHour;
use Laravel\Sanctum\Sanctum;

function createCompanyOwner(Company $company): User
{
    return User::factory()->create([
        'role' => Role::Owner,
        'company_id' => $company->id,
    ]);
}

function actingAsCompanyOwner(?Company $company = null): array
{
    $company ??= Company::factory()->create();
    $owner = createCompanyOwner($company);
    Sanctum::actingAs($owner);

    return compact('company', 'owner');
}

function createCompanyUser(Company $company, Role $role): User
{
    return User::factory()->create([
        'role' => $role,
        'company_id' => $company->id,
    ]);
}

/**
 * @return array{owner: User, employee: Employee, service: Service, client: Client, date: \Carbon\Carbon}
 */
function setupBookableSlot(Company $company): array
{
    $owner = createCompanyOwner($company);

    $employeeUser = createCompanyUser($company, Role::Employee);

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

    return compact('owner', 'employee', 'service', 'client', 'date');
}

function createAppointment(
    Company $company,
    AppointmentStatus $status = AppointmentStatus::Scheduled,
    array $attributes = [],
): Appointment {
    $client = Client::factory()->create(['company_id' => $company->id]);
    $employee = Employee::factory()->create(['company_id' => $company->id]);
    $service = Service::factory()->create(['company_id' => $company->id]);

    $startsAt = now()->addDays(2)->setTime(10, 0);

    return Appointment::factory()->create(array_merge([
        'company_id' => $company->id,
        'client_id' => $client->id,
        'employee_id' => $employee->id,
        'service_id' => $service->id,
        'status' => $status,
        'starts_at' => $startsAt,
        'ends_at' => $startsAt->copy()->addMinutes(30),
    ], $attributes));
}
