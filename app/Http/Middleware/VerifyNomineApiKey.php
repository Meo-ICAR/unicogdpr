<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

/**
 * Autentica le chiamate di unicooam che leggono le nomine privacy con una chiave dedicata nell'intestazione X-Api-Key
 * (`services.nomine.api_key`, NOMINE_API_KEY). Senza chiave configurata il servizio è spento (503): mai aperto per dimenticanza.
 */
class VerifyNomineApiKey
{
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) config('services.nomine.api_key');

        if ($expected === '') {
            Log::error('API nomine disabilitata: NOMINE_API_KEY non configurata.');

            throw new HttpException(503, 'Servizio non configurato.');
        }

        if (! hash_equals($expected, (string) $request->header('X-Api-Key', ''))) {
            Log::warning('Accesso all\'API nomine rifiutato: chiave mancante o non valida.', ['path' => $request->path()]);

            throw new HttpException(401, 'Non autorizzato.');
        }

        return $next($request);
    }
}
