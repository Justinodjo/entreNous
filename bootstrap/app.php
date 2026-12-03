<?php

use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\Honeypot;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => EnsureAdmin::class,
            'honeypot' => Honeypot::class,
        ]);

        // Les invités qui visitent une route protégée sont envoyés vers la connexion de l'administration.
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));

        // Le webhook est appelé par FedaPay (pas de session) : il est authentifié par la signature X-FEDAPAY-SIGNATURE.
        $middleware->validateCsrfTokens(except: ['webhooks/fedapay']);

        $middleware->append(SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();