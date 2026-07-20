<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->belongsToCompany();
    }

    public function view(User $user, Employee $model): bool
    {
        return $user->company_id === $model->company_id;
    }

    public function create(User $user): bool
    {
        return $user->belongsToCompany();
    }

    public function update(User $user, Employee $model): bool
    {
        return $user->company_id === $model->company_id;
    }

    public function delete(User $user, Employee $model): bool
    {
        return $user->company_id === $model->company_id && ($user->isOwner() || $user->isAdmin());
    }
}
