<?php

namespace App\Jobs;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ScheduleAppointmentRemindersJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        $windowStart = now()->addHours(23);
        $windowEnd = now()->addHours(25);

        Appointment::query()
            ->whereNull('reminder_sent_at')
            ->whereIn('status', [AppointmentStatus::Scheduled->value, AppointmentStatus::Confirmed->value])
            ->whereBetween('starts_at', [$windowStart, $windowEnd])
            ->pluck('id')
            ->each(fn (int $id) => SendAppointmentReminderJob::dispatch($id));
    }
}
