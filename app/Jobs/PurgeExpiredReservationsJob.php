<?php

namespace App\Jobs;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

/**
 * Cancela reservas ainda em "scheduled" cujo horário já passou
 * (ex.: holds não confirmados / no-shows administrativos).
 */
class PurgeExpiredReservationsJob implements ShouldQueue
{
    use Queueable;

    public function handle(): void
    {
        Appointment::query()
            ->where('status', AppointmentStatus::Scheduled->value)
            ->where('starts_at', '<', now()->subHours(2))
            ->update([
                'status' => AppointmentStatus::Cancelled->value,
                'cancelled_at' => now(),
                'cancellation_reason' => 'Expired reservation (auto-purged)',
            ]);
    }
}
