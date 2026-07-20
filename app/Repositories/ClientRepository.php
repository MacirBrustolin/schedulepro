<?php

namespace App\Repositories;

use App\Models\Client;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClientRepository
{
    public function paginateForCompany(int $companyId, int $perPage = 15): LengthAwarePaginator
    {
        return Client::query()
            ->forCompany($companyId)
            ->latest()
            ->paginate($perPage);
    }

    public function findForCompany(int $companyId, int $id): Client
    {
        return Client::query()->forCompany($companyId)->findOrFail($id);
    }

    public function create(array $data): Client
    {
        return Client::query()->create($data);
    }
}
