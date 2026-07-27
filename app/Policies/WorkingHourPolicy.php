<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WorkingHour;

class WorkingHourPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->belongsToCompany();
    }

    public function create(User $user): bool
    {
        return $user->belongsToCompany();
    }

    public function update(User $user, WorkingHour $workingHour): bool
    {
        return $user->company_id === $workingHour->employee->company_id;
    }

    public function delete(User $user, WorkingHour $workingHour): bool
    {
        return $user->company_id === $workingHour->employee->company_id;
    }
}
