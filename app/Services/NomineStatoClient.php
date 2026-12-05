<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

/** Legge da unicooam lo stato dell'invio delle nomine (conteggi, senza dati di contatto). */
class NomineStatoClient
{
    /**
     * @return array{invio_attivo: bool, riepilogo: array<string, int>}|null null se unicooam non è configurato o non risponde
     */
    public function stato(): ?array
    {
        $url = (string) config('services.nomine_stato.url');
        $key = (string) config('services.nomine_stato.key');

        if ($url === '' || $key === '') {
            return null;
        }

        return Cache::remember('nomine-stato', 300, function () use ($url, $key): ?array {
            try {
                $response = Http::withHeaders(['X-Api-Key' => $key])->acceptJson()->timeout(15)->get(rtrim($url, '/').'/api/nomine/stato');
            } catch (Throwable) {
                return null;
            }

            return $response->successful() ? $response->json() : null;
        });
    }
}
