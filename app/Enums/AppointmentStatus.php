<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case Scheduled = 'scheduled';
    case Confirmed = 'confirmed';
    case Cancelled = 'cancelled';
    case Completed = 'completed';
    case NoShow = 'no_show';

    public function isCancellable(): bool
    {
        return in_array($this, [self::Scheduled, self::Confirmed], true);
    }

    public function isFinal(): bool
    {
        return in_array($this, [self::Cancelled, self::Completed, self::NoShow], true);
    }
}
