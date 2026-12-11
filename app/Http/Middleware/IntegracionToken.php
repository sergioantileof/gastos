<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

/**
 * Autentica a otro sistema con un token fijo (Authorization: Bearer ...). Las operaciones se hacen a nombre
 * del usuario definido en INTEGRACION_USER_ID.
 */
class IntegracionToken
{
    public function handle(Request $request, Closure $next)
    {
        $token = (string) config('integracion.token');
        $userId = config('integracion.user_id');
        if ($token === '' || !$userId) {
            return response()->json(['mensaje' => 'La integración no está configurada (INTEGRACION_API_TOKEN / INTEGRACION_USER_ID).'], 503);
        }
        if (!hash_equals($token, (string) $request->bearerToken())) {
            return response()->json(['mensaje' => 'Token inválido.'], 401);
        }
        $user = User::find($userId);
        if (!$user) {
            return response()->json(['mensaje' => 'El usuario de la integración no existe.'], 503);
        }
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
