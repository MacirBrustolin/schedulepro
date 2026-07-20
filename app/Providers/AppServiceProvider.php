<?php

namespace App\Providers;

use App\Events\AppointmentCancelled;
use App\Events\AppointmentConfirmed;
use App\Events\AppointmentCreated;
use App\Listeners\LogAppointmentAudit;
use App\Listeners\SendAppointmentCancellationEmail;
use App\Listeners\SendAppointmentConfirmationEmail;
use App\Models\Appointment;
use App\Observers\AppointmentObserver;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Appointment::observe(AppointmentObserver::class);

        Event::listen(AppointmentCreated::class, SendAppointmentConfirmationEmail::class);
        Event::listen(AppointmentCreated::class, LogAppointmentAudit::class);
        Event::listen(AppointmentCancelled::class, SendAppointmentCancellationEmail::class);
        Event::listen(AppointmentCancelled::class, LogAppointmentAudit::class);
        Event::listen(AppointmentConfirmed::class, LogAppointmentAudit::class);

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
