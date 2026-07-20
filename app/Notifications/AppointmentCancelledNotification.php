<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentCancelledNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Appointment $appointment) {}

    /** @return list<string> */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Agendamento cancelado — SchedulePro')
            ->greeting('Olá '.$notifiable->name.'!')
            ->line('Seu agendamento foi cancelado.')
            ->line('Horário original: '.$this->appointment->starts_at->format('d/m/Y H:i'))
            ->when($this->appointment->cancellation_reason, fn ($m) => $m->line('Motivo: '.$this->appointment->cancellation_reason));
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'appointment_id' => $this->appointment->id,
            'uuid' => $this->appointment->uuid,
            'type' => 'appointment_cancelled',
        ];
    }
}
