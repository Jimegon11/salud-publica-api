<?php

use App\Http\ApiResponse;
use App\Http\Middleware\ApiBoundary;
use App\Http\Middleware\RequireRole;
use App\Http\Middleware\VerifyToken;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(api: __DIR__.'/../routes/api.php', commands: __DIR__.'/../routes/console.php')
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->prepend(ApiBoundary::class);
        $middleware->alias(['token' => VerifyToken::class, 'role' => RequireRole::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Laravel puede convertir excepciones en respuestas dentro del pipeline.
        $exceptions->render(fn (Throwable $e) => ApiResponse::error($e));
    })->create();
