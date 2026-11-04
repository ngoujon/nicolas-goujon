<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

/**
 * Sonde de santé (GET/HEAD), exposée publiquement en /health par le nginx du
 * conteneur web. Le site n'a pas de base de données : répondre prouve que
 * nginx → PHP → Laravel fonctionne.
 *
 * Volontairement minimale : aucun paramètre lu, aucune écriture, aucune session,
 * et une réponse qui ne révèle rien (ni version, ni environnement).
 */
class HealthController
{
    public function __invoke(): JsonResponse
    {
        return response()->json(['status' => 'ok'], 200, [
            'Cache-Control' => 'no-store',
            'X-Robots-Tag' => 'noindex, nofollow',
        ]);
    }
}
