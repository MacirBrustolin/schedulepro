<?php

namespace App\Actions\Appointment;

use App\DTO\CreateAppointmentData;
use App\Enums\AppointmentStatus;
use App\Events\AppointmentCreated;
use App\Exceptions\AppointmentConflictException;
use App\Exceptions\SlotUnavailableException;
use App\Models\Appointment;
use App\Models\Client;
use App\Models\Employee;
use App\Models\Service;
use App\Repositories\AppointmentRepository;
use App\Services\AvailabilityService;
use App\Support\Database\ExclusionViolation;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

class CreateAppointmentAction
{
    public function __construct(
        private readonly AppointmentRepository $appointments,
        private readonly AvailabilityService $availability,
    ) {}

    public function execute(int $companyId, CreateAppointmentData $data): Appointment
    {
        return DB::transaction(function () use ($companyId, $data) {
            Client::query()
                ->forCompany($companyId)
                ->findOrFail($data->client_id);

            Employee::query()
                ->forCompany($companyId)
                ->findOrFail($data->employee_id);

            $service = Service::query()
                ->forCompany($companyId)
                ->findOrFail($data->service_id);

            $startsAt = Carbon::parse($data->starts_at);
            $endsAt = $startsAt->copy()->addMinutes($service->duration_minutes);

            if (! $this->availability->isSlotAvailable($data->employee_id, $service, $startsAt)) {
                throw new SlotUnavailableException;
            }

            if ($this->appointments->overlapping($data->employee_id, $startsAt, $endsAt, lockForUpdate: true)->isNotEmpty()) {
                throw new AppointmentConflictException;
            }

            try {
                $appointment = $this->appointments->create([
                    'company_id' => $companyId,
                    'client_id' => $data->client_id,
                    'employee_id' => $data->employee_id,
                    'service_id' => $data->service_id,
                    'starts_at' => $startsAt,
                    'ends_at' => $endsAt,
                    'status' => AppointmentStatus::Scheduled,
                    'notes' => $data->notes,
                    'price' => $service->price,
                ]);
            } catch (QueryException $exception) {
                if (ExclusionViolation::isAppointmentOverlap($exception)) {
                    throw new AppointmentConflictException;
                }

                throw $exception;
            }

            event(new AppointmentCreated($appointment));

            return $appointment->load(['client', 'employee.user', 'service']);
        });
    }
}
