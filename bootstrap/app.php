<?php

use App\Http\Middleware\SetRealIp;
use App\Exceptions\ActionException;
use App\Http\Middleware\Localization;
use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        then: function () {
            Route::middleware([
                'api',
                'web',
            ])
                ->group(base_path('routes/appointments.php'))
                ->group(base_path('routes/authentication.php'))
                ->group(base_path('routes/booking.php'))
                ->group(base_path('routes/dadata.php'))
                ->group(base_path('routes/options.php'))
                ->group(base_path('routes/schedules.php'))
                ->group(base_path('routes/setup.php'))
                ->group(base_path('routes/telegram.php'))
                ->group(base_path('routes/vendor.php'));
        }
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->validateCsrfTokens(except: [
            '*',
        ]);
        $middleware->prepend(SetRealIp::class);
        $middleware->prepend(Localization::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->dontReport([
            ActionException::class,
        ]);

        $exceptions->render(function (ActionException $e) {
            return err(message: $e->getMessage(), statusCode: $e->getCode());
        });
    })->create();
