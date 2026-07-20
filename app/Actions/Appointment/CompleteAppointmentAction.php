<?php

namespace App\Actions\Appointment;

use App\Enums\AppointmentStatus;
use App\Exceptions\InvalidAppointmentStateException;
use App\Models\Appointment;

class CompleteAppointmentAction
{
    public function execute(Appointment $appointment): Appointment
    {
        if (! in_array($appointment->status, [AppointmentStatus::Scheduled, AppointmentStatus::Confirmed], true)) {
            throw new InvalidAppointmentStateException('Only scheduled or confirmed appointments can be completed.');
        }

        $appointment->update(['status' => AppointmentStatus::Completed]);

        return $appointment->fresh(['client', 'employee.user', 'service']);
    }
}
