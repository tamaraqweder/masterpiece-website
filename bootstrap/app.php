<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\VisitorMiddleware;
use App\Http\Middleware\StaffMiddleware;
use App\Http\Middleware\SetLocale;

return Application::configure(basePath: dirname(__DIR__))

    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {

        // Middleware Aliases

        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'visitor' => VisitorMiddleware::class,
            'staff' => StaffMiddleware::class,
            'locale' => SetLocale::class,
        ]);


        // Language Cookie

        $middleware->encryptCookies(except: [
            'visitor_language',
        ]);


        // Stripe Webhook CSRF Exception

        $middleware->validateCsrfTokens([
            'stripe/webhook',
        ]);


        // Unauthenticated Users

        $middleware->redirectGuestsTo(function (Request $request) {

            if ($request->is('admin/*')) {
                return route('admin.login');
            }

            return route('login');
        });


        // Authenticated Users

        $middleware->redirectUsersTo(function (Request $request) {

            if ($request->user()->role === 'admin') {
                return route('admin.dashboard');
            }

            if ($request->user()->role === 'staff') {
                return route('staff.dashboard');
            }

            return route('visitor.home');
        });

    })

    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();