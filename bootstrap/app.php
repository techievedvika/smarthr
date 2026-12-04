<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Foundation\Configuration\Exceptions;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            if (file_exists(base_path('routes/custom.php'))) {
                Route::middleware('api')
                    ->prefix('custom')
                    ->name('custom.')
                    ->group(base_path('routes/custom.php'));
            }
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'hrorbit.auth' => \App\Http\Middleware\HrorbitAuth::class,
            'hrorbit.role' => \App\Http\Middleware\CheckRole::class,
            'permission' => \App\Http\Middleware\CheckPermission::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {

            if ($e->getStatusCode() !== 403) {
                return null;
            }

            $message = $e->getMessage() ?: 'You do not have permission to perform this action.';

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => $message
                ], 403);
            }

            if (!$request->is('modules/*') || !session('admin')) {
                return null;
            }

            if (!$request->isMethod('GET') && !$request->isMethod('HEAD')) {
                if ($request->routeIs('employees.*') && hasPermission('employees.view_all')) {
                    return redirect()->route('employee.list')->with('error', $message);
                }

                if ($request->routeIs('departments.*') && hasPermission('departments.view')) {
                    return redirect()->route('employee.department')->with('error', $message);
                }

                if ($request->routeIs('designations.*') && hasPermission('designations.view')) {
                    return redirect()->route('employee.designation')->with('error', $message);
                }
            }

            return redirect()->route('dashboard')->with('error', $message);
        });
    })
    ->create();