<?php

use App\Exceptions\AppointmentConflictException;
use App\Exceptions\InvalidAppointmentStateException;
use App\Exceptions\SlotUnavailableException;
use App\Http\Middleware\EnsureCompanyAccess;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'company' => EnsureCompanyAccess::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->renderable(function (AppointmentConflictException $e, Request $request) {
            return $e->render($request);
        });

        $exceptions->renderable(function (SlotUnavailableException $e, Request $request) {
            return $e->render($request);
        });

        $exceptions->renderable(function (InvalidAppointmentStateException $e, Request $request) {
            return $e->render($request);
        });
    })->create();
