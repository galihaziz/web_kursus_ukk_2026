<?php

// Import middleware role kustom
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    // Daftarkan file routing aplikasi
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    // Konfigurasi middleware global, alias role, dan arah redirect
    ->withMiddleware(function (Middleware $middleware) {
        // Alias middleware untuk pembatasan role per route
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);

        // Arahkan tamu yang belum login ke halaman masuk
        $middleware->redirectGuestsTo(fn () => route('login'));

        // Arahkan user yang sudah login dari halaman guest ke dashboard
        $middleware->redirectUsersTo(fn () => route('dashboard'));
    })
    // Konfigurasi penanganan error
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
