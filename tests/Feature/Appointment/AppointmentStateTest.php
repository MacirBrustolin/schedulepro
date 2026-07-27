<?php

use App\Enums\AppointmentStatus;
use App\Models\Company;

it('confirms a scheduled appointment', function () {
    ['company' => $company, 'owner' => $owner] = actingAsCompanyOwner();
    $appointment = createAppointment($company, AppointmentStatus::Scheduled);

    $this->postJson("/api/v1/appointments/{$appointment->id}/confirm")
        ->assertOk()
        ->assertJsonPath('data.status', 'confirmed');
});

it('cancels a scheduled appointment with a reason', function () {
    ['company' => $company, 'owner' => $owner] = actingAsCompanyOwner();
    $appointment = createAppointment($company, AppointmentStatus::Scheduled);

    $this->postJson("/api/v1/appointments/{$appointment->id}/cancel", [
        'cancellation_reason' => 'Client unavailable',
    ])
        ->assertOk()
        ->assertJsonPath('data.status', 'cancelled')
        ->assertJsonPath('data.cancellation_reason', 'Client unavailable');
});

it('completes a confirmed appointment', function () {
    ['company' => $company, 'owner' => $owner] = actingAsCompanyOwner();
    $appointment = createAppointment($company, AppointmentStatus::Confirmed);

    $this->postJson("/api/v1/appointments/{$appointment->id}/complete")
        ->assertOk()
        ->assertJsonPath('data.status', 'completed');
});

it('rejects confirming an already confirmed appointment', function () {
    ['company' => $company, 'owner' => $owner] = actingAsCompanyOwner();
    $appointment = createAppointment($company, AppointmentStatus::Confirmed);

    $this->postJson("/api/v1/appointments/{$appointment->id}/confirm")
        ->assertUnprocessable()
        ->assertJsonPath('error', 'invalid_appointment_state');
});

it('rejects cancelling a completed appointment', function () {
    ['company' => $company, 'owner' => $owner] = actingAsCompanyOwner();
    $appointment = createAppointment($company, AppointmentStatus::Completed);

    $this->postJson("/api/v1/appointments/{$appointment->id}/cancel")
        ->assertUnprocessable()
        ->assertJsonPath('error', 'invalid_appointment_state');
});

it('rejects completing a cancelled appointment', function () {
    ['company' => $company, 'owner' => $owner] = actingAsCompanyOwner();
    $appointment = createAppointment($company, AppointmentStatus::Cancelled);

    $this->postJson("/api/v1/appointments/{$appointment->id}/complete")
        ->assertUnprocessable()
        ->assertJsonPath('error', 'invalid_appointment_state');
});

it('allows owners to delete appointments', function () {
    ['company' => $company, 'owner' => $owner] = actingAsCompanyOwner();
    $appointment = createAppointment($company);

    $this->deleteJson("/api/v1/appointments/{$appointment->id}")
        ->assertNoContent();
});
