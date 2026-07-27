<?php

namespace App\Services;

use App\Actions\Appointment\CancelAppointmentAction;
use App\Actions\Appointment\CompleteAppointmentAction;
use App\Actions\Appointment\ConfirmAppointmentAction;
use App\Actions\Appointment\CreateAppointmentAction;
use App\DTO\CreateAppointmentData;
use App\Models\Appointment;
use App\Repositories\AppointmentRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class AppointmentService
{
    public function __construct(
        private readonly AppointmentRepository $appointments,
        private readonly CreateAppointmentAction $createAction,
        private readonly CancelAppointmentAction $cancelAction,
        private readonly ConfirmAppointmentAction $confirmAction,
        private readonly CompleteAppointmentAction $completeAction,
    ) {}

    public function list(int $companyId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->appointments->paginateForCompany($companyId, $perPage);
    }

    public function find(int $companyId, int $id): Appointment
    {
        return $this->appointments->findForCompany($companyId, $id);
    }

    public function store(int $companyId, CreateAppointmentData $data): Appointment
    {
        return $this->createAction->execute($companyId, $data);
    }

    public function cancel(Appointment $appointment, ?string $reason = null): Appointment
    {
        return $this->cancelAction->execute($appointment, $reason);
    }

    public function confirm(Appointment $appointment): Appointment
    {
        return $this->confirmAction->execute($appointment);
    }

    public function complete(Appointment $appointment): Appointment
    {
        return $this->completeAction->execute($appointment);
    }

    public function delete(Appointment $appointment): void
    {
        $appointment->delete();
    }
}
