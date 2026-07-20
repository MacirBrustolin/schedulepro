<?php

namespace App\Policies;

use App\Models\Service;
use App\Models\User;

class ServicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->belongsToCompany();
    }

    public function view(User $user, Service $model): bool
    {
        return $user->company_id === $model->company_id;
    }

    public function create(User $user): bool
    {
        return $user->belongsToCompany();
    }

    public function update(User $user, Service $model): bool
    {
        return $user->company_id === $model->company_id;
    }

    public function delete(User $user, Service $model): bool
    {
        return $user->company_id === $model->company_id && ($user->isOwner() || $user->isAdmin());
    }
}
