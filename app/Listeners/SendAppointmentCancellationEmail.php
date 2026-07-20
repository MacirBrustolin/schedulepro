<?php

namespace App\Listeners;

use App\Events\AppointmentCancelled;
use App\Notifications\AppointmentCancelledNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAppointmentCancellationEmail implements ShouldQueue
{
    public function handle(AppointmentCancelled $event): void
    {
        $appointment = $event->appointment->loadMissing('client');

        if ($appointment->client?->email) {
            $appointment->client->notify(new AppointmentCancelledNotification($appointment));
        }
    }
}
