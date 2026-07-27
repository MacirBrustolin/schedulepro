<?php

use App\Enums\Role;
use App\Models\Client;
use App\Models\Company;
use App\Models\Employee;
use App\Models\Service;
use App\Models\User;
use App\Policies\AppointmentPolicy;
use App\Policies\ClientPolicy;
use App\Policies\CompanyPolicy;
use App\Policies\EmployeePolicy;
use App\Policies\ServicePolicy;

it('enforces client policy rules by role', function () {
    $company = Company::factory()->create();
    $otherCompany = Company::factory()->create();

    $owner = User::factory()->create(['role' => Role::Owner, 'company_id' => $company->id]);
    $employee = User::factory()->create(['role' => Role::Employee, 'company_id' => $company->id]);
    $client = Client::factory()->create(['company_id' => $company->id]);
    $foreignClient = Client::factory()->create(['company_id' => $otherCompany->id]);

    $policy = new ClientPolicy;

    expect($policy->view($owner, $client))->toBeTrue()
        ->and($policy->view($owner, $foreignClient))->toBeFalse()
        ->and($policy->delete($owner, $client))->toBeTrue()
        ->and($policy->delete($employee, $client))->toBeFalse();
});

it('enforces service and employee delete rules for admins', function () {
    $company = Company::factory()->create();

    $admin = User::factory()->create(['role' => Role::Admin, 'company_id' => $company->id]);
    $employeeUser = User::factory()->create(['role' => Role::Employee, 'company_id' => $company->id]);
    $service = Service::factory()->create(['company_id' => $company->id]);
    $employee = Employee::factory()->create(['company_id' => $company->id]);

    expect((new ServicePolicy)->delete($admin, $service))->toBeTrue()
        ->and((new ServicePolicy)->delete($employeeUser, $service))->toBeFalse()
        ->and((new EmployeePolicy)->delete($admin, $employee))->toBeTrue()
        ->and((new EmployeePolicy)->delete($employeeUser, $employee))->toBeFalse();
});

it('enforces appointment delete rules and company update rules', function () {
    $company = Company::factory()->create();
    $owner = User::factory()->create(['role' => Role::Owner, 'company_id' => $company->id]);
    $employee = User::factory()->create(['role' => Role::Employee, 'company_id' => $company->id]);
    $appointment = createAppointment($company);

    expect((new AppointmentPolicy)->delete($owner, $appointment))->toBeTrue()
        ->and((new AppointmentPolicy)->delete($employee, $appointment))->toBeFalse()
        ->and((new CompanyPolicy)->update($owner, $company))->toBeTrue()
        ->and((new CompanyPolicy)->update($employee, $company))->toBeFalse();
});
