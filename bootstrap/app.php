<?php

use App\Http\Middleware\LocaleMiddleware;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            LocaleMiddleware::class,
        ]);

        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function (Response $response, \Throwable $exception, Request $request) {
            if ($response->getStatusCode() === 419) {
                if ($request->is('logout') || $request->routeIs('logout')) {
                    if (Auth::check()) {
                        Auth::logout();
                    }

                    if ($request->hasSession()) {
                        $request->session()->invalidate();
                        $request->session()->regenerateToken();
                    }

                    return redirect()->route('login');
                }

                return redirect()->back(302, [], route('login'))
                    ->withInput($request->except(['password', 'password_confirmation', '_token']))
                    ->with(
                        'error',
                        app()->getLocale() === 'en'
                            ? 'Your page session expired due to inactivity. Please try again.'
                            : 'Sesi halaman telah tamat tempoh. Halaman telah disegarkan, sila cuba sekali lagi.'
                    );
            }

            return $response;
        });
    })->create();
