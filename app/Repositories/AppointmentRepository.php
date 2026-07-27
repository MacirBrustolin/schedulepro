<?php

namespace App\Repositories;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class AppointmentRepository
{
    public function paginateForCompany(int $companyId, int $perPage = 15): LengthAwarePaginator
    {
        return Appointment::query()
            ->forCompany($companyId)
            ->with(['client', 'employee.user', 'service'])
            ->latest('starts_at')
            ->paginate($perPage);
    }

    public function findForCompany(int $companyId, int $id): Appointment
    {
        return Appointment::query()
            ->forCompany($companyId)
            ->with(['client', 'employee.user', 'service', 'payments'])
            ->findOrFail($id);
    }

    public function create(array $data): Appointment
    {
        return Appointment::query()->create($data);
    }

    /**
     * @return Collection<int, Appointment>
     */
    public function overlapping(
        int $employeeId,
        CarbonInterface $startsAt,
        CarbonInterface $endsAt,
        ?int $excludeId = null,
        bool $lockForUpdate = false,
    ): Collection {
        return Appointment::query()
            ->where('employee_id', $employeeId)
            ->whereNotIn('status', [AppointmentStatus::Cancelled->value])
            ->where('starts_at', '<', $endsAt)
            ->where('ends_at', '>', $startsAt)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->when($lockForUpdate, fn ($q) => $q->lockForUpdate())
            ->get();
    }

    /**
     * @return Collection<int, Appointment>
     */
    public function forEmployeeOnDate(int $employeeId, CarbonInterface $date): Collection
    {
        return Appointment::query()
            ->where('employee_id', $employeeId)
            ->whereNotIn('status', [AppointmentStatus::Cancelled->value])
            ->whereDate('starts_at', $date->toDateString())
            ->orderBy('starts_at')
            ->get();
    }
}
