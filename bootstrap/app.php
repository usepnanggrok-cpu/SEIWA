<?php

/**
 * File: bootstrap/app.php
 * Fungsi: Inisialisasi bootstrapping aplikasi Laravel
 * Deskripsi: Mengonfigurasi container aplikasi, routing (web, console), exception handling, dan registrasi middleware.
 */

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\CheckActiveUser;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SetLocale;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => RoleMiddleware::class,
            'admin' => AdminMiddleware::class,
            'check.active' => CheckActiveUser::class,
        ]);
        $middleware->appendToGroup('web', CheckActiveUser::class);
        $middleware->appendToGroup('web', SetLocale::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
