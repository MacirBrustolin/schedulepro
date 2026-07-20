<?php

namespace App\Repositories;

use App\Models\Service;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ServiceRepository
{
    public function paginateForCompany(int $companyId, int $perPage = 15): LengthAwarePaginator
    {
        return Service::query()
            ->forCompany($companyId)
            ->latest()
            ->paginate($perPage);
    }

    public function findForCompany(int $companyId, int $id): Service
    {
        return Service::query()->forCompany($companyId)->findOrFail($id);
    }

    public function create(array $data): Service
    {
        return Service::query()->create($data);
    }
}
