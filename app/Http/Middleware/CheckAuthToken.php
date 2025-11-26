<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class CheckAuthToken
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Leer el header Authorization
        $authHeader = $request->header('Authorization');

        if (! $authHeader || ! str_starts_with($authHeader, 'Bearer ')) {
            return response()->json([
                'message' => 'Token no proporcionado',
            ], 401);
        }

        $token = substr($authHeader, 7); // quita "Bearer "

        // 2. Llamar al micro de autenticación (puerto 8000)
        try {
            $response = Http::withToken($token)
                ->get('http://127.0.0.1:8000/api/validate-token');

            if ($response->failed()) {
                return response()->json([
                    'message' => 'Token inválido o expirado',
                ], 401);
            }

            // Opcional: pasar usuario al request
            $request->merge(['auth_user' => $response->json('user')]);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al validar el token',
                'error'   => $e->getMessage(),
            ], 500);
        }

        // 3. Continuar al siguiente paso del pipeline
        return $next($request);
    }
}
