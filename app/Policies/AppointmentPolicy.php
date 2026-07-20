<?php

namespace App\Policies;

use App\Models\Appointment;
use App\Models\User;

class AppointmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->belongsToCompany();
    }

    public function view(User $user, Appointment $model): bool
    {
        return $user->company_id === $model->company_id;
    }

    public function create(User $user): bool
    {
        return $user->belongsToCompany();
    }

    public function update(User $user, Appointment $model): bool
    {
        return $user->company_id === $model->company_id;
    }

    public function delete(User $user, Appointment $model): bool
    {
        return $user->company_id === $model->company_id && ($user->isOwner() || $user->isAdmin());
    }
}
