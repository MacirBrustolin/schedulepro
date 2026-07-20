<?php

namespace App\Repositories;

use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EmployeeRepository
{
    public function paginateForCompany(int $companyId, int $perPage = 15): LengthAwarePaginator
    {
        return Employee::query()
            ->forCompany($companyId)
            ->with(['user', 'services'])
            ->latest()
            ->paginate($perPage);
    }

    public function findForCompany(int $companyId, int $id): Employee
    {
        return Employee::query()
            ->forCompany($companyId)
            ->with(['user', 'services', 'workingHours'])
            ->findOrFail($id);
    }

    public function create(array $data): Employee
    {
        return Employee::query()->create($data);
    }
}
