<?php

namespace App\Services\Mail;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Token applicativo di Microsoft Graph (OAuth2 client credentials) dell'app configurata in services.msgraph.
 * I permessi applicativi (Mail.Send, Mail.Read) valgono solo per le caselle a cui l'amministratore del tenant
 * li ha limitati in Exchange (RBAC for Applications): vedi docs/mail-graph.md.
 */
class GraphApplicationAuth
{
    /**
     * @param  array{tenant_id?: ?string, client_id?: ?string, client_secret?: ?string}  $config
     */
    public function __construct(private readonly array $config) {}

    public static function fromConfig(?string $tenantId = null): self
    {
        $config = (array) config('services.msgraph');

        if (filled($tenantId)) {
            $config['tenant_id'] = $tenantId;
        }

        return new self($config);
    }

    public function accessToken(): string
    {
        return (string) (Cache::get($this->cacheKey()) ?: $this->requestToken());
    }

    /**
     * Scarta il token in cache, ad esempio dopo un 401 di Graph.
     */
    public function forget(): void
    {
        Cache::forget($this->cacheKey());
    }

    private function requestToken(): string
    {
        foreach (['tenant_id', 'client_id', 'client_secret'] as $key) {
            if (blank($this->config[$key] ?? null)) {
                throw new RuntimeException("Configurazione Microsoft Graph incompleta: manca {$key} (services.msgraph).");
            }
        }

        $response = Http::asForm()->timeout(30)->post("https://login.microsoftonline.com/{$this->config['tenant_id']}/oauth2/v2.0/token", [
            'grant_type' => 'client_credentials',
            'client_id' => $this->config['client_id'],
            'client_secret' => $this->config['client_secret'],
            'scope' => 'https://graph.microsoft.com/.default',
        ]);

        if (! $response->successful() || blank($response->json('access_token'))) {
            throw new RuntimeException('Token Microsoft Graph non ottenuto: '.self::errorMessage($response));
        }

        $token = (string) $response->json('access_token');
        Cache::put($this->cacheKey(), $token, max(60, (int) $response->json('expires_in', 3600) - 120));

        return $token;
    }

    private function cacheKey(): string
    {
        return 'msgraph.token.'.md5((string) ($this->config['tenant_id'] ?? '').(string) ($this->config['client_id'] ?? ''));
    }

    public static function errorMessage(Response $response): string
    {
        $error = $response->json('error');
        $detail = is_array($error)
            ? trim(($error['code'] ?? '').': '.($error['message'] ?? ''), ': ')
            : (string) ($response->json('error_description') ?: $response->reason());

        return "Microsoft Graph HTTP {$response->status()}: {$detail}";
    }
}
