<?php

namespace App\Actions\Appointment;

use App\Enums\AppointmentStatus;
use App\Events\AppointmentConfirmed;
use App\Exceptions\InvalidAppointmentStateException;
use App\Models\Appointment;

class ConfirmAppointmentAction
{
    public function execute(Appointment $appointment): Appointment
    {
        if ($appointment->status !== AppointmentStatus::Scheduled) {
            throw new InvalidAppointmentStateException('Only scheduled appointments can be confirmed.');
        }

        $appointment->update(['status' => AppointmentStatus::Confirmed]);

        event(new AppointmentConfirmed($appointment));

        return $appointment->fresh(['client', 'employee.user', 'service']);
    }
}
