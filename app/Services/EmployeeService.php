<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\Employee;
use App\Models\User;
use App\Repositories\EmployeeRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EmployeeService
{
    public function __construct(
        private readonly EmployeeRepository $employees,
    ) {}

    public function list(int $companyId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->employees->paginateForCompany($companyId, $perPage);
    }

    public function find(int $companyId, int $id): Employee
    {
        return $this->employees->findForCompany($companyId, $id);
    }

    public function store(int $companyId, array $data): Employee
    {
        return DB::transaction(function () use ($companyId, $data) {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'] ?? Str::password(12),
                'phone' => $data['phone'] ?? null,
                'role' => Role::Employee,
                'company_id' => $companyId,
            ]);

            $employee = $this->employees->create([
                'company_id' => $companyId,
                'user_id' => $user->id,
                'title' => $data['title'] ?? null,
                'bio' => $data['bio'] ?? null,
                'color' => $data['color'] ?? '#3B82F6',
                'is_active' => $data['is_active'] ?? true,
            ]);

            if (! empty($data['service_ids'])) {
                $employee->services()->sync($data['service_ids']);
            }

            return $employee->load(['user', 'services']);
        });
    }

    public function update(Employee $employee, array $data): Employee
    {
        return DB::transaction(function () use ($employee, $data) {
            if (isset($data['name']) || isset($data['email']) || isset($data['phone'])) {
                $employee->user->update(array_filter([
                    'name' => $data['name'] ?? null,
                    'email' => $data['email'] ?? null,
                    'phone' => $data['phone'] ?? null,
                ], fn ($v) => $v !== null));
            }

            $employee->update(array_filter([
                'title' => $data['title'] ?? null,
                'bio' => $data['bio'] ?? null,
                'color' => $data['color'] ?? null,
                'is_active' => $data['is_active'] ?? null,
            ], fn ($v) => $v !== null));

            if (array_key_exists('service_ids', $data)) {
                $employee->services()->sync($data['service_ids'] ?? []);
            }

            return $employee->fresh(['user', 'services', 'workingHours']);
        });
    }

    public function delete(Employee $employee): void
    {
        $employee->delete();
    }
}
