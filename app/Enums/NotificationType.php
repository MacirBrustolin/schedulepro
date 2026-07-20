<?php

namespace App\Enums;

enum NotificationType: string
{
    case AppointmentCreated = 'appointment_created';
    case AppointmentConfirmed = 'appointment_confirmed';
    case AppointmentCancelled = 'appointment_cancelled';
    case AppointmentReminder = 'appointment_reminder';
}
