<?php

namespace App\Jobs;

use App\Models\Appointment;
use App\Notifications\AppointmentReminderNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendAppointmentReminderJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $appointmentId) {}

    public function handle(): void
    {
        $appointment = Appointment::query()->with('client')->find($this->appointmentId);

        if (! $appointment || $appointment->reminder_sent_at) {
            return;
        }

        if ($appointment->client?->email) {
            $appointment->client->notify(new AppointmentReminderNotification($appointment));
        }

        $appointment->update(['reminder_sent_at' => now()]);
    }
}
