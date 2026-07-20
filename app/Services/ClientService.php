<?php

namespace App\Services;

use App\Models\Client;
use App\Repositories\ClientRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClientService
{
    public function __construct(
        private readonly ClientRepository $clients,
    ) {}

    public function list(int $companyId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->clients->paginateForCompany($companyId, $perPage);
    }

    public function find(int $companyId, int $id): Client
    {
        return $this->clients->findForCompany($companyId, $id);
    }

    public function store(int $companyId, array $data): Client
    {
        $data['company_id'] = $companyId;

        return $this->clients->create($data);
    }

    public function update(Client $client, array $data): Client
    {
        $client->update($data);

        return $client->fresh();
    }

    public function delete(Client $client): void
    {
        $client->delete();
    }
}
