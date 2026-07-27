<?php

use App\Actions\Appointment\CancelAppointmentAction;
use App\Actions\Appointment\CompleteAppointmentAction;
use App\Actions\Appointment\ConfirmAppointmentAction;
use App\Enums\AppointmentStatus;
use App\Exceptions\InvalidAppointmentStateException;
use App\Models\Company;

it('confirms only scheduled appointments', function () {
    $company = Company::factory()->create();
    $appointment = createAppointment($company, AppointmentStatus::Scheduled);

    $result = (new ConfirmAppointmentAction)->execute($appointment);

    expect($result->status)->toBe(AppointmentStatus::Confirmed);
});

it('throws when confirming a non-scheduled appointment', function () {
    $company = Company::factory()->create();
    $appointment = createAppointment($company, AppointmentStatus::Completed);

    (new ConfirmAppointmentAction)->execute($appointment);
})->throws(InvalidAppointmentStateException::class);

it('cancels cancellable appointments', function () {
    $company = Company::factory()->create();
    $appointment = createAppointment($company, AppointmentStatus::Confirmed);

    $result = (new CancelAppointmentAction)->execute($appointment, 'No show');

    expect($result->status)->toBe(AppointmentStatus::Cancelled)
        ->and($result->cancellation_reason)->toBe('No show');
});

it('completes scheduled or confirmed appointments', function () {
    $company = Company::factory()->create();
    $scheduled = createAppointment($company, AppointmentStatus::Scheduled);
    $confirmed = createAppointment($company, AppointmentStatus::Confirmed);

    expect((new CompleteAppointmentAction)->execute($scheduled)->status)->toBe(AppointmentStatus::Completed)
        ->and((new CompleteAppointmentAction)->execute($confirmed)->status)->toBe(AppointmentStatus::Completed);
});

it('throws when completing a cancelled appointment', function () {
    $company = Company::factory()->create();
    $appointment = createAppointment($company, AppointmentStatus::Cancelled);

    (new CompleteAppointmentAction)->execute($appointment);
})->throws(InvalidAppointmentStateException::class);
