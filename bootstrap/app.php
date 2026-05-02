<?php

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
        
        // --- TAMBAHKAN KODINGAN INI ---
        $middleware->redirectTo(
            guests: '/login', // Kalau belum login, lempar ke halaman login
            users: '/'        // Kalau sudah login tapi buka hal login lagi, lempar ke dashboard
        );
        // ------------------------------

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();