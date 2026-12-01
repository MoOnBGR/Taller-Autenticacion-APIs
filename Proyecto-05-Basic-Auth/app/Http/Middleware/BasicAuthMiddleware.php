<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class BasicAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $header = $request->header('Authorization');

        if (!$header || !str_starts_with($header, 'Basic ')) {
            return $this->unauthorized();
        }

        $encoded = substr($header, 6);
        $decoded = base64_decode($encoded, true);

        if ($decoded === false || !str_contains($decoded, ':')) {
            return $this->unauthorized();
        }

        [$email, $password] = explode(':', $decoded, 2);

        if (!Auth::attempt(['email' => $email, 'password' => $password])) {
            return $this->unauthorized();
        }

        return $next($request);
    }

    private function unauthorized()
    {
        return response()->json(['message' => 'Unauthorized.'], 401)
            ->header('WWW-Authenticate', 'Basic realm="API"');
    }
}
