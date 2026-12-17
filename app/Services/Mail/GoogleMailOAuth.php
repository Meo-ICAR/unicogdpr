<?php

namespace App\Services\Mail;

use App\Models\MailAccount;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Collegamento di una casella Gmail / Google Workspace con OAuth 2.0 (codice di autorizzazione, accesso offline):
 * l'utente accede con la casella, Google restituisce un access token e un refresh token salvati cifrati.
 * La lettura usa lo scope https://www.googleapis.com/auth/gmail.readonly (scope ristretto: l'app richiede la verifica Google).
 * Il flusso usa `state` anti-CSRF e PKCE (S256).
 */
class GoogleMailOAuth
{
    public const SCOPES = 'https://www.googleapis.com/auth/gmail.readonly openid email';

    public static function redirectUri(): string
    {
        return (string) (config('services.google.mail_redirect') ?: url('/mail-oauth/google/callback'));
    }

    /** Genera il code_verifier PKCE (RFC 7636): 64 caratteri casuali, alfabeto unreserved. */
    public static function newCodeVerifier(): string
    {
        return rtrim(strtr(base64_encode(random_bytes(48)), '+/', '-_'), '=');
    }

    public function authorizationUrl(MailAccount $account, string $state, string $codeVerifier): string
    {
        $codeChallenge = rtrim(strtr(base64_encode(hash('sha256', $codeVerifier, true)), '+/', '-_'), '=');

        return 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
            'client_id' => $this->clientId(),
            'response_type' => 'code',
            'redirect_uri' => self::redirectUri(),
            'scope' => self::SCOPES,
            'access_type' => 'offline',
            'prompt' => 'consent',
            'login_hint' => $account->email_address,
            'state' => $state,
            'code_challenge' => $codeChallenge,
            'code_challenge_method' => 'S256',
        ]);
    }

    /** Scambia il codice con i token e li salva sulla casella; rifiuta se l'utente ha acceduto con un altro indirizzo. */
    public function complete(MailAccount $account, string $code, string $codeVerifier): void
    {
        $response = Http::asForm()->timeout(20)->post('https://oauth2.googleapis.com/token', [
            'client_id' => $this->clientId(),
            'client_secret' => $this->clientSecret(),
            'grant_type' => 'authorization_code',
            'code' => $code,
            'code_verifier' => $codeVerifier,
            'redirect_uri' => self::redirectUri(),
        ]);

        if ($response->failed()) {
            throw new RuntimeException('Google ha rifiutato il collegamento: '.mb_substr((string) ($response->json('error_description') ?: $response->json('error')), 0, 200));
        }

        $signedIn = $this->signedInAddress((string) $response->json('id_token'));

        if ($signedIn !== null && strcasecmp($signedIn, (string) $account->email_address) !== 0) {
            throw new RuntimeException("Hai acceduto come {$signedIn}, ma la casella è {$account->email_address}: riprova accedendo con l'account della casella.");
        }

        if (blank($response->json('refresh_token'))) {
            throw new RuntimeException('Google non ha restituito il refresh token: revoca l\'accesso dell\'app dall\'account Google e ripeti il collegamento.');
        }

        $account->forceFill([
            'auth_type' => 'oauth2',
            'provider' => 'google',
            'access_token' => $response->json('access_token'),
            'refresh_token' => $response->json('refresh_token'),
            'token_expires_at' => now()->addSeconds((int) $response->json('expires_in', 3600)),
        ])->save();
    }

    /** Rinnova l'access token con il refresh token e lo salva sulla casella. */
    public function refresh(MailAccount $account): void
    {
        $response = Http::asForm()->timeout(20)->post('https://oauth2.googleapis.com/token', [
            'client_id' => $this->clientId(),
            'client_secret' => $this->clientSecret(),
            'grant_type' => 'refresh_token',
            'refresh_token' => $account->refresh_token,
        ]);

        if ($response->failed()) {
            throw new RuntimeException("MailAccount #{$account->id}: rinnovo del token rifiutato da Google (".mb_substr((string) ($response->json('error_description') ?: $response->json('error')), 0, 120).'): serve ricollegare l\'account.');
        }

        $account->forceFill([
            'access_token' => $response->json('access_token'),
            'refresh_token' => $response->json('refresh_token') ?: $account->refresh_token,
            'token_expires_at' => now()->addSeconds((int) $response->json('expires_in', 3600)),
        ])->save();
    }

    private function signedInAddress(string $idToken): ?string
    {
        $payload = json_decode((string) base64_decode(strtr(explode('.', $idToken)[1] ?? '', '-_', '+/')), true);

        return $payload['email'] ?? null;
    }

    private function clientId(): ?string
    {
        return config('services.google.mail_client_id') ?: config('services.google.client_id');
    }

    private function clientSecret(): ?string
    {
        return config('services.google.mail_client_secret') ?: config('services.google.client_secret');
    }
}
