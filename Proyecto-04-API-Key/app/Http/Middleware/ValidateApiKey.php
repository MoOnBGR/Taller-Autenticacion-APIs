<?php

namespace App\Http\Middleware;

use App\Models\ApiClient;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ValidateApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('X-API-Key');

        if (! $key) {
            return response()->json(['message' => 'API Key requerida'], 401);
        }

        $client = ApiClient::where('api_key', hash('sha256', $key))
            ->where('activo', true)
            ->first();

        if (! $client) {
            Log::warning('API Key rechazada', ['ip' => $request->ip(), 'ruta' => $request->path()]);
            return response()->json(['message' => 'API Key inválida'], 401);
        }

        $client->forceFill(['ultimo_uso_at' => now()])->save();
        $request->attributes->set('api_client', $client);

        // Uso básico: nunca se registra la clave ni el encabezado
        Log::info('API Key usada', [
            'client_id' => $client->id,
            'cliente' => $client->nombre,
            'metodo' => $request->method(),
            'ruta' => $request->path(),
            'ip' => $request->ip(),
        ]);

        return $next($request);
    }
}
