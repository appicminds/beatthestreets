<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        apiPrefix: 'api/v1',
        then: function () {
            Route::middleware('api')
                ->prefix('api/v1/admin')
                ->name('api.v1.admin.')
                ->group(base_path('routes/admin.php'));
        },
        channels: __DIR__ . '/../routes/channels.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);

        $middleware->api(prepend: [
            \App\Http\Middleware\ForceJsonResponse::class,
            \App\Http\Middleware\AssignRequestId::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, $request) {
            if (!$request->is('api/*'))
                return null;

            return match (true) {
                $e instanceof \Illuminate\Validation\ValidationException => \App\Helpers\ApiResponse::error('Validation failed', 422, $e->errors(), 'VALIDATION_ERROR'),
                $e instanceof \Illuminate\Auth\AuthenticationException => \App\Helpers\ApiResponse::error('Unauthenticated', 401, null, 'UNAUTHENTICATED'),
                $e instanceof \Illuminate\Auth\Access\AuthorizationException => \App\Helpers\ApiResponse::error('Not allowed', 403, null, 'UNAUTHORIZED'),
                $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException => \App\Helpers\ApiResponse::error('Resource not found', 404, null, 'RESOURCE_NOT_FOUND'),
                $e instanceof \Symfony\Component\HttpKernel\Exception\NotFoundHttpException => \App\Helpers\ApiResponse::error('Endpoint not found', 404, null, 'ROUTE_NOT_FOUND'),
                $e instanceof \Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException => \App\Helpers\ApiResponse::error('Method not allowed', 405, null, 'METHOD_NOT_ALLOWED'),
                $e instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException => \App\Helpers\ApiResponse::error('Too many requests', 429, null, 'RATE_LIMITED'),
                default => \App\Helpers\ApiResponse::error(
                    config('app.debug') ? $e->getMessage() : 'Server error',
                    500,
                    config('app.debug') ? ['trace' => $e->getTrace()] : null,
                    'SERVER_ERROR'
                ),
            };
        });
    })->create();

