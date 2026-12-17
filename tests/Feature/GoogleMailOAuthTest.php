<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\MailAccount;
use App\Services\Mail\GoogleMailOAuth;
use App\Services\Mail\ImapConnectionFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class GoogleMailOAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.google.client_id' => 'client-g', 'services.google.client_secret' => 'segreto-g', 'services.google.mail_redirect' => 'https://unicogdpr.test/mail-oauth/google/callback']);
    }

    private function account(): MailAccount
    {
        return MailAccount::factory()->create([
            'company_id' => Company::factory()->create()->id,
            'email_address' => 'privacy@lead2com.co',
            'imap_host' => 'imap.gmail.com',
            'imap_username' => 'privacy@lead2com.co',
        ]);
    }

    private function idToken(string $email): string
    {
        return 'h.'.rtrim(strtr(base64_encode((string) json_encode(['email' => $email])), '+/', '-_'), '=').'.s';
    }

    public function test_authorization_url_requests_mail_scope_offline_access_and_consent(): void
    {
        $url = app(GoogleMailOAuth::class)->authorizationUrl($this->account(), 'stato-1', 'verifier-di-prova');
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

        $this->assertStringStartsWith('https://accounts.google.com/o/oauth2/v2/auth', $url);
        $this->assertStringContainsString('https://www.googleapis.com/auth/gmail.readonly', $query['scope']);
        $this->assertStringNotContainsString('https://mail.google.com/', $query['scope']);
        $this->assertSame('offline', $query['access_type']);
        $this->assertSame('consent', $query['prompt']);
        $this->assertSame('S256', $query['code_challenge_method']);
        $this->assertSame(rtrim(strtr(base64_encode(hash('sha256', 'verifier-di-prova', true)), '+/', '-_'), '='), $query['code_challenge']);
        $this->assertSame('privacy@lead2com.co', $query['login_hint']);
        $this->assertSame('https://unicogdpr.test/mail-oauth/google/callback', $query['redirect_uri']);
    }

    public function test_complete_switches_the_account_to_oauth_with_encrypted_tokens(): void
    {
        Http::fake(['oauth2.googleapis.com/*' => Http::response(['access_token' => 'acc-1', 'refresh_token' => 'ref-1', 'expires_in' => 3600, 'id_token' => $this->idToken('Privacy@lead2com.co')])]);
        $account = $this->account();

        app(GoogleMailOAuth::class)->complete($account, 'codice', 'verifier');

        $account->refresh();
        $this->assertSame('oauth2', $account->auth_type);
        $this->assertSame('google', $account->provider);
        $this->assertSame('ref-1', $account->refresh_token);
        $this->assertNotSame('ref-1', DB::table('mail_accounts')->where('id', $account->id)->value('refresh_token'));
    }

    public function test_complete_rejects_another_user_and_keeps_the_password_setup(): void
    {
        Http::fake(['oauth2.googleapis.com/*' => Http::response(['access_token' => 'a', 'refresh_token' => 'r', 'expires_in' => 3600, 'id_token' => $this->idToken('altro@lead2com.co')])]);
        $account = $this->account();

        try {
            app(GoogleMailOAuth::class)->complete($account, 'codice', 'verifier');
            $this->fail('Doveva rifiutare un altro utente.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('altro@lead2com.co', $e->getMessage());
        }

        $this->assertNotSame('oauth2', $account->fresh()->auth_type);
    }

    public function test_complete_requires_a_refresh_token(): void
    {
        Http::fake(['oauth2.googleapis.com/*' => Http::response(['access_token' => 'a', 'expires_in' => 3600, 'id_token' => $this->idToken('privacy@lead2com.co')])]);

        $this->expectExceptionMessage('refresh token');

        app(GoogleMailOAuth::class)->complete($this->account(), 'codice', 'verifier');
    }

    public function test_imap_factory_refreshes_an_expired_google_token(): void
    {
        Http::fake(['oauth2.googleapis.com/*' => Http::response(['access_token' => 'acc-2', 'expires_in' => 3600])]);
        $account = $this->account();
        $account->forceFill(['auth_type' => 'oauth2', 'provider' => 'google', 'access_token' => 'vecchio', 'refresh_token' => 'ref-1', 'token_expires_at' => now()->subHour()])->save();

        app(ImapConnectionFactory::class)->make($account);

        $this->assertSame('acc-2', $account->fresh()->access_token);
        $this->assertSame('ref-1', $account->fresh()->refresh_token);
        Http::assertSent(fn ($r) => $r['grant_type'] === 'refresh_token' && $r['refresh_token'] === 'ref-1');
    }

    public function test_redirect_route_requires_login(): void
    {
        $this->get(route('mail-oauth.google.redirect', $this->account()))->assertRedirect();
    }
}
