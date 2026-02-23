<?php

namespace App\Http\Middleware;

use App\Helpers\ApiResponse;
use App\Helpers\JwtToken;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class JwtAuthenticate
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authorization = $request->header('Authorization');

        if (! $authorization || ! str_starts_with($authorization, 'Bearer ')) {
            return ApiResponse::error('Token manquant.', null, 401);
        }

        $token = substr($authorization, 7);

        $payload = JwtToken::decode($token);

        if (! $payload || empty($payload['sub'])) {
            return ApiResponse::error('Token invalide ou expiré.', null, 401);
        }

        $query = User::query();

        if (! empty($payload['uuid'])) {
            $user = $query->where('uuid', $payload['uuid'])->first();
        } else {
            $user = $query->find($payload['sub']);
        }

        if (! $user) {
            return ApiResponse::error('Utilisateur introuvable.', null, 401);
        }

        Auth::setUser($user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}

