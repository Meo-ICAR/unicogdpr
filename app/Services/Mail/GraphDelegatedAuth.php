<?php

namespace App\Services\Mail;

use App\Models\MailOauthToken;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Invio con Microsoft Graph in delega: l'utente della casella accede una sola volta (codice di autorizzazione con PKCE),
 * il refresh token viene salvato cifrato e usato per ottenere gli access token. Non servono permessi di amministratore
 * se il tenant consente il consenso dell'utente (altrimenti Microsoft risponde AADSTS90094/65001/650056).
 */
class GraphDelegatedAuth
{
    public const SCOPES = 'offline_access https://graph.microsoft.com/Mail.Send https://graph.microsoft.com/Mail.Read https://graph.microsoft.com/User.Read';

    /**
     * @param  array{tenant_id?: ?string, client_id?: ?string, client_secret?: ?string, mailbox?: ?string, redirect_uri?: ?string}  $config
     */
    public function __construct(private array $config) {}

    public function mailbox(): string
    {
        return (string) ($this->config['mailbox'] ?? '');
    }

    /**
     * @return array{url: string, state: string, verifier: string}
     */
    public function begin(): array
    {
        $verifier = Str::random(64);
        $state = Str::random(40);

        $url = $this->authority().'/authorize?'.http_build_query([
            'client_id' => $this->required('client_id'),
            'response_type' => 'code',
            'redirect_uri' => $this->redirectUri(),
            'response_mode' => 'query',
            'scope' => self::SCOPES,
            'state' => $state,
            'login_hint' => $this->mailbox(),
            'code_challenge' => rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '='),
            'code_challenge_method' => 'S256',
        ]);

        return ['url' => $url, 'state' => $state, 'verifier' => $verifier];
    }

    /**
     * Scambia il codice con i token. Salva solo se l'utente che ha acceduto è la casella configurata.
     */
    public function complete(string $code, string $verifier): MailOauthToken
    {
        $response = $this->tokenRequest([
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => $this->redirectUri(),
            'code_verifier' => $verifier,
            'scope' => self::SCOPES,
        ]);

        $accessToken = (string) $response->json('access_token');
        $refreshToken = (string) $response->json('refresh_token');

        if ($refreshToken === '') {
            throw new RuntimeException('Microsoft non ha restituito il refresh token (manca offline_access): il collegamento non durerebbe.');
        }

        $me = Http::withToken($accessToken)->acceptJson()->timeout(20)->get('https://graph.microsoft.com/v1.0/me?$select=userPrincipalName,mail');
        $signedIn = (string) ($me->json('mail') ?: $me->json('userPrincipalName'));
        $upn = (string) $me->json('userPrincipalName');

        if (! $me->successful() || ! in_array(strtolower($this->mailbox()), [strtolower($signedIn), strtolower($upn)], true)) {
            throw new RuntimeException('Hai acceduto come '.($signedIn ?: 'un utente sconosciuto').' ma la casella è '.$this->mailbox().': nulla è stato salvato.');
        }

        return MailOauthToken::query()->updateOrCreate(['mailbox' => $this->mailbox()], [
            'user_principal_name' => $upn,
            'refresh_token' => $refreshToken,
            'access_token' => $accessToken,
            'access_token_expires_at' => now()->addSeconds((int) $response->json('expires_in', 3600) - 60),
            'scope' => (string) $response->json('scope'),
        ]);
    }

    public function isAuthorized(): bool
    {
        return MailOauthToken::query()->where('mailbox', $this->mailbox())->exists();
    }

    /**
     * Access token valido: quello salvato se non scade a breve, altrimenti rinnovato col refresh token (ruotato se ne arriva uno nuovo).
     */
    public function accessToken(): string
    {
        $token = MailOauthToken::query()->where('mailbox', $this->mailbox())->first();

        if ($token === null) {
            throw new RuntimeException('Casella '.$this->mailbox().' non autorizzata: esegui php artisan mail:authorize-graph.');
        }

        if ($token->access_token !== null && $token->access_token_expires_at?->isFuture()) {
            return $token->access_token;
        }

        $response = $this->tokenRequest([
            'grant_type' => 'refresh_token',
            'refresh_token' => $token->refresh_token,
            'scope' => self::SCOPES,
        ]);

        $token->update([
            'access_token' => $response->json('access_token'),
            'refresh_token' => $response->json('refresh_token') ?: $token->refresh_token,
            'access_token_expires_at' => now()->addSeconds((int) $response->json('expires_in', 3600) - 60),
        ]);

        return (string) $response->json('access_token');
    }

    /** Segna scaduto l'access token salvato (dopo un 401), così il prossimo uso lo rinnova. */
    public function invalidate(): void
    {
        MailOauthToken::query()->where('mailbox', $this->mailbox())->update(['access_token_expires_at' => now()->subMinute()]);
    }

    /**
     * @param  array<string, string>  $params
     */
    private function tokenRequest(array $params): Response
    {
        $secret = $this->config['client_secret'] ?? null;

        $response = Http::asForm()->timeout(30)->post($this->authority().'/token', array_filter([
            'client_id' => $this->required('client_id'),
            'client_secret' => $secret,
        ] + $params));

        if (! $response->successful() || blank($response->json('access_token'))) {
            $description = (string) $response->json('error_description');

            throw new RuntimeException('Microsoft ha rifiutato la richiesta ('.$response->json('error').'): '.mb_substr(Str::before($description, "\r\n"), 0, 300));
        }

        return $response;
    }

    private function authority(): string
    {
        return 'https://login.microsoftonline.com/'.($this->config['tenant_id'] ?: 'organizations').'/oauth2/v2.0';
    }

    private function redirectUri(): string
    {
        return $this->required('redirect_uri');
    }

    private function required(string $key): string
    {
        $value = $this->config[$key] ?? null;

        if (blank($value)) {
            throw new RuntimeException("Configurazione Microsoft Graph incompleta: manca {$key} (services.msgraph).");
        }

        return (string) $value;
    }
}
