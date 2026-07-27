<?php

use App\Enums\AppointmentStatus;
use App\Jobs\PurgeExpiredReservationsJob;
use App\Models\Company;
use App\Notifications\AppointmentCreatedNotification;
use Illuminate\Support\Facades\Notification;
use Laravel\Sanctum\Sanctum;

it('purges expired scheduled appointments', function () {
    $company = Company::factory()->create();
    $appointment = createAppointment($company, AppointmentStatus::Scheduled, [
        'starts_at' => now()->subHours(3),
        'ends_at' => now()->subHours(3)->addMinutes(30),
    ]);

    (new PurgeExpiredReservationsJob)->handle();

    $appointment->refresh();

    expect($appointment->status)->toBe(AppointmentStatus::Cancelled)
        ->and($appointment->cancellation_reason)->toBe('Expired reservation (auto-purged)');
});

it('does not purge recent scheduled appointments', function () {
    $company = Company::factory()->create();
    $appointment = createAppointment($company, AppointmentStatus::Scheduled, [
        'starts_at' => now()->subMinutes(30),
        'ends_at' => now()->subMinutes(5),
    ]);

    (new PurgeExpiredReservationsJob)->handle();

    expect($appointment->fresh()->status)->toBe(AppointmentStatus::Scheduled);
});

it('sends appointment confirmation notification to client', function () {
    Notification::fake();

    $company = Company::factory()->create();
    ['owner' => $owner, 'employee' => $employee, 'service' => $service, 'client' => $client, 'date' => $date] = setupBookableSlot($company);

    Sanctum::actingAs($owner);

    $this->postJson('/api/v1/appointments', [
        'client_id' => $client->id,
        'employee_id' => $employee->id,
        'service_id' => $service->id,
        'starts_at' => $date->format('Y-m-d H:i:s'),
    ])->assertCreated();

    Notification::assertSentTo($client, AppointmentCreatedNotification::class);
});
