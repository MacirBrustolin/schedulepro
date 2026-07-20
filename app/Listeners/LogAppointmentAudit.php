<?php

namespace App\Listeners;

use App\Events\AppointmentCancelled;
use App\Events\AppointmentConfirmed;
use App\Events\AppointmentCreated;
use App\Models\AuditLog;

class LogAppointmentAudit
{
    public function handle(AppointmentCreated|AppointmentCancelled|AppointmentConfirmed $event): void
    {
        $action = match ($event::class) {
            AppointmentCreated::class => 'appointment.created',
            AppointmentCancelled::class => 'appointment.cancelled',
            AppointmentConfirmed::class => 'appointment.confirmed',
        };

        AuditLog::query()->create([
            'company_id' => $event->appointment->company_id,
            'user_id' => auth()->id(),
            'action' => $action,
            'auditable_type' => $event->appointment::class,
            'auditable_id' => $event->appointment->id,
            'new_values' => $event->appointment->toArray(),
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
        ]);
    }
}
