<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',          // 👈 IMPORTANTE
        commands: __DIR__.'/../routes/console.php',
        // health: __DIR__.'/../routes/health.php', // déjalo comentado si no tienes este archivo
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'auth.micro' => \App\Http\Middleware\CheckAuthToken::class,
        ]);
    })

    

    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
