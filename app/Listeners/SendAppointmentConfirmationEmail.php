<?php

namespace App\Listeners;

use App\Events\AppointmentCreated;
use App\Notifications\AppointmentCreatedNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAppointmentConfirmationEmail implements ShouldQueue
{
    public function handle(AppointmentCreated $event): void
    {
        $appointment = $event->appointment->loadMissing('client');

        if ($appointment->client?->email) {
            $appointment->client->notify(new AppointmentCreatedNotification($appointment));
        }
    }
}
