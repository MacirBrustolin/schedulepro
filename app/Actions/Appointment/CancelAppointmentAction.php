<?php

namespace App\Actions\Appointment;

use App\Enums\AppointmentStatus;
use App\Events\AppointmentCancelled;
use App\Exceptions\InvalidAppointmentStateException;
use App\Models\Appointment;

class CancelAppointmentAction
{
    public function execute(Appointment $appointment, ?string $reason = null): Appointment
    {
        if (! $appointment->status->isCancellable()) {
            throw new InvalidAppointmentStateException('Only scheduled or confirmed appointments can be cancelled.');
        }

        $appointment->update([
            'status' => AppointmentStatus::Cancelled,
            'cancelled_at' => now(),
            'cancellation_reason' => $reason,
        ]);

        event(new AppointmentCancelled($appointment));

        return $appointment->fresh(['client', 'employee.user', 'service']);
    }
}
