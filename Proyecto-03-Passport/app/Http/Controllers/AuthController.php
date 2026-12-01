<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\Client;

class AuthController extends Controller
{
    /**
     * Identidad del consumidor autenticado.
     * Con client credentials el token representa a una aplicación, no a una persona.
     */
    public function me(Request $request): JsonResponse
    {
        $claims = $this->claims($request);
        $client = Client::find($claims['sub'] ?? null);

        return response()->json([
            'data' => [
                'tipo'       => 'cliente_oauth',
                'client_id'  => $claims['sub'] ?? null,
                'nombre'     => $client?->name,
                'scopes'     => $claims['scopes'] ?? [],
                'expira_en'  => isset($claims['exp'])
                    ? Carbon::createFromTimestamp($claims['exp'])->toIso8601String()
                    : null,
            ],
        ]);
    }

    /**
     * Revoca el token actual.
     */
    public function logout(Request $request): JsonResponse
    {
        $claims = $this->claims($request);

        DB::table('oauth_access_tokens')
            ->where('id', $claims['jti'] ?? null)
            ->update(['revoked' => true]);

        return response()->json(['message' => 'Token revocado correctamente']);
    }

    /**
     * Lee los claims del JWT. Solo se llama después de que el middleware
     * de Passport ya verificó firma, expiración y revocación.
     */
    private function claims(Request $request): array
    {
        $partes = explode('.', $request->bearerToken() ?? '');
        $json = base64_decode(strtr($partes[1] ?? '', '-_', '+/'));

        return json_decode($json, true) ?? [];
    }
}
