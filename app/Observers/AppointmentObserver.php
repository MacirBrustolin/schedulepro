<?php

namespace App\Observers;

use App\Models\Appointment;
use App\Models\AuditLog;

class AppointmentObserver
{
    public function created(Appointment $appointment): void
    {
        $this->log($appointment, 'created', null, $appointment->toArray());
    }

    public function updated(Appointment $appointment): void
    {
        $this->log($appointment, 'updated', $appointment->getOriginal(), $appointment->getChanges());
    }

    public function deleted(Appointment $appointment): void
    {
        $this->log($appointment, 'deleted', $appointment->toArray(), null);
    }

    /**
     * @param  array<string, mixed>|null  $old
     * @param  array<string, mixed>|null  $new
     */
    private function log(Appointment $appointment, string $action, ?array $old, ?array $new): void
    {
        AuditLog::query()->create([
            'company_id' => $appointment->company_id,
            'user_id' => auth()->id(),
            'action' => "appointment.{$action}",
            'auditable_type' => Appointment::class,
            'auditable_id' => $appointment->id,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->userAgent(),
        ]);
    }
}
