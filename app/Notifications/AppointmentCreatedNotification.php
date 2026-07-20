<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentCreatedNotification extends Notification implements ShouldQueue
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
        $appointment = $this->appointment->loadMissing(['service', 'employee.user']);

        return (new MailMessage)
            ->subject('Agendamento confirmado — SchedulePro')
            ->greeting('Olá '.$notifiable->name.'!')
            ->line('Seu agendamento foi criado com sucesso.')
            ->line('Serviço: '.$appointment->service?->name)
            ->line('Profissional: '.$appointment->employee?->user?->name)
            ->line('Horário: '.$appointment->starts_at->format('d/m/Y H:i'))
            ->line('Status: '.$appointment->status->value);
    }

    /** @return array<string, mixed> */
    public function toArray(object $notifiable): array
    {
        return [
            'appointment_id' => $this->appointment->id,
            'uuid' => $this->appointment->uuid,
            'starts_at' => $this->appointment->starts_at?->toIso8601String(),
            'status' => $this->appointment->status->value,
            'type' => 'appointment_created',
        ];
    }
}
