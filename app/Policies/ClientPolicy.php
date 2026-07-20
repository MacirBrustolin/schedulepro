<?php

namespace App\Policies;

use App\Models\Client;
use App\Models\User;

class ClientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->belongsToCompany();
    }

    public function view(User $user, Client $model): bool
    {
        return $user->company_id === $model->company_id;
    }

    public function create(User $user): bool
    {
        return $user->belongsToCompany();
    }

    public function update(User $user, Client $model): bool
    {
        return $user->company_id === $model->company_id;
    }

    public function delete(User $user, Client $model): bool
    {
        return $user->company_id === $model->company_id && ($user->isOwner() || $user->isAdmin());
    }
}
