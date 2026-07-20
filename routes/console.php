<?php

use App\Jobs\PurgeExpiredReservationsJob;
use App\Jobs\ScheduleAppointmentRemindersJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new ScheduleAppointmentRemindersJob)->hourly();
Schedule::job(new PurgeExpiredReservationsJob)->daily();
