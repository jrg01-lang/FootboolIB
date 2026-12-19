<?php

use App\Http\Middleware\ApiKeyMiddleware;
use App\Http\Middleware\CheckRoleAdminMiddleware;
use App\Http\Middleware\EnsureEmailIsVerified;
use App\Http\Middleware\MultiAuthMiddleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting( // Rutes presents a 'web.php' i 'api.php'
        using: function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));
            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'verified' => EnsureEmailIsVerified::class,
            'CHECK-ROLEADMIN' => CheckRoleAdminMiddleware::class, // 'CHECK-ROLEADMIN' és l'alias del middleware
            'API-KEY' => ApiKeyMiddleware::class, // 'API-KEY' és l'alias del middleware
            'MULTI-AUTH' => MultiAuthMiddleware::class, // 'MULTI-AUTH' és l'alias del middleware
        ]);

        // Aplicar middleware específic per a API: "app/Providers/AppServiceProvider.php"
        $middleware->api('throttle:api'); // aplica "rate limiting"
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Manejar excepcions per a rutes API

        // Error 404
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'No hem trobat elements.',
                ], 404);
            }
        });

        // Error 401: usuari no autenticat
        $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'No estàs autenticat.',
                ], 401);
            }
        });

        // Error 422: validació
        $exceptions->render(function (ValidationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => $e->getMessage(),
                    'errors' => $e->errors(),
                ], 422);
            }
        });

        // Error genèric
        $exceptions->render(function (Throwable $e, Request $request) {
            if ($request->is('api/*')) {
                $status = $e instanceof HttpExceptionInterface ? $e->getStatusCode() : 500;

                return response()->json([
                    'message' => 'S\'ha produït un error: '.$e->getMessage(),
                ], $status);
            }
        });
    })
    ->create();
