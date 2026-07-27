<?php

use App\Enums\AppointmentStatus;
use App\Models\Company;

it('returns dashboard summary metrics', function () {
    ['company' => $company] = actingAsCompanyOwner();

    createAppointment($company, AppointmentStatus::Completed, [
        'starts_at' => now()->startOfWeek()->addDay()->setTime(11, 0),
        'ends_at' => now()->startOfWeek()->addDay()->setTime(11, 30),
        'price' => 120,
    ]);

    $response = $this->getJson('/api/v1/dashboard')->assertOk();

    $response->assertJsonStructure([
        'data' => [
            'today',
            'this_week',
            'revenue',
            'top_services',
            'top_employee',
        ],
    ]);

    expect($response->json('data.this_week'))->toBeGreaterThanOrEqual(1);
    expect($response->json('data.revenue'))->toBeGreaterThanOrEqual(120);
});
