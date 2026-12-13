<?php

namespace App\Http\Middleware;

use App\Models\Token;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $raw = $request->bearerToken();
        abort_unless($raw && strlen($raw) === 64, 401);
        $token = Token::with('user')->where('digest', hash('sha256', $raw))
            ->where('expires_at', '>', now())->first();
        abort_unless($token?->user, 401);
        $request->setUserResolver(fn () => $token->user);
        $request->attributes->set('access_token', $token);

        return $next($request);
    }
}
