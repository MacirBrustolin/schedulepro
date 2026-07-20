<?php

namespace App\Services;

use App\Models\Service;
use App\Repositories\ServiceRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ServiceCatalogService
{
    public function __construct(
        private readonly ServiceRepository $services,
    ) {}

    public function list(int $companyId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->services->paginateForCompany($companyId, $perPage);
    }

    public function find(int $companyId, int $id): Service
    {
        return $this->services->findForCompany($companyId, $id);
    }

    public function store(int $companyId, array $data): Service
    {
        $data['company_id'] = $companyId;

        return $this->services->create($data);
    }

    public function update(Service $service, array $data): Service
    {
        $service->update($data);

        return $service->fresh();
    }

    public function delete(Service $service): void
    {
        $service->delete();
    }
}
