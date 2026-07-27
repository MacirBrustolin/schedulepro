<?php

namespace App\Providers;

use App\Events\AppointmentCancelled;
use App\Events\AppointmentCreated;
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
        Event::listen(AppointmentCancelled::class, SendAppointmentCancellationEmail::class);

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
