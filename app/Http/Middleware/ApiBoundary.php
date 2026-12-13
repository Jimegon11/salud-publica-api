<?php

namespace App\Http\Middleware;

use App\Http\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ApiBoundary
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $request->headers->set('Accept', 'application/json');

            return $next($request);
        } catch (Throwable $e) {
            report($e);

            return ApiResponse::error($e);
        }
    }
}
