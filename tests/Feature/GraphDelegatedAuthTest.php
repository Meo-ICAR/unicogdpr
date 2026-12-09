<?php

namespace Tests\Feature;

use App\Models\MailOauthToken;
use App\Services\Mail\GraphDelegatedAuth;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class GraphDelegatedAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.msgraph' => [
            'tenant_id' => 'tenant-1', 'client_id' => 'client-1', 'client_secret' => 'segreto', 'mailbox' => 'privacy@races.it',
            'mode' => 'delegated', 'redirect_uri' => 'http://localhost:800/admin/oauth/callback/microsoft',
        ]]);
    }

    private function auth(): GraphDelegatedAuth
    {
        return app(GraphDelegatedAuth::class);
    }

    public function test_authorization_url_uses_pkce_scopes_and_login_hint(): void
    {
        $begin = $this->auth()->begin();
        parse_str((string) parse_url($begin['url'], PHP_URL_QUERY), $query);

        $this->assertStringStartsWith('https://login.microsoftonline.com/tenant-1/oauth2/v2.0/authorize', $begin['url']);
        $this->assertSame('S256', $query['code_challenge_method']);
        $this->assertSame('privacy@races.it', $query['login_hint']);
        $this->assertStringContainsString('Mail.Send', $query['scope']);
        $this->assertStringContainsString('offline_access', $query['scope']);
        $this->assertSame($begin['state'], $query['state']);
    }

    public function test_complete_stores_encrypted_tokens_for_the_configured_mailbox(): void
    {
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'acc-1', 'refresh_token' => 'ref-1', 'expires_in' => 3600, 'scope' => 'Mail.Send User.Read']),
            'graph.microsoft.com/*' => Http::response(['userPrincipalName' => 'Privacy@races.it', 'mail' => 'privacy@races.it']),
        ]);

        $token = $this->auth()->complete('codice', 'verifier');

        $this->assertSame('ref-1', $token->refresh_token);
        $this->assertNotSame('ref-1', DB::table('mail_oauth_tokens')->value('refresh_token'));
        $this->assertNotSame('acc-1', DB::table('mail_oauth_tokens')->value('access_token'));
        Http::assertSent(fn (Request $r) => str_contains($r->url(), '/token') && $r['code_verifier'] === 'verifier' && $r['grant_type'] === 'authorization_code');
    }

    public function test_complete_rejects_another_user_and_saves_nothing(): void
    {
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'acc-1', 'refresh_token' => 'ref-1', 'expires_in' => 3600]),
            'graph.microsoft.com/*' => Http::response(['userPrincipalName' => 'altro@races.it', 'mail' => 'altro@races.it']),
        ]);

        $this->expectException(RuntimeException::class);

        try {
            $this->auth()->complete('codice', 'verifier');
        } finally {
            $this->assertDatabaseCount('mail_oauth_tokens', 0);
        }
    }

    public function test_refusal_reports_the_microsoft_error_code(): void
    {
        Http::fake(['login.microsoftonline.com/*' => Http::response(['error' => 'invalid_grant', 'error_description' => "AADSTS90094: The grant requires admin permission.\r\nTrace ID: x"], 400)]);

        $this->expectExceptionMessage('AADSTS90094');

        $this->auth()->complete('codice', 'verifier');
    }

    public function test_send_refreshes_token_rotates_refresh_token_and_posts_to_me(): void
    {
        MailOauthToken::factory()->create(['refresh_token' => 'ref-1']);
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'acc-2', 'refresh_token' => 'ref-2', 'expires_in' => 3600]),
            'graph.microsoft.com/*' => Http::response('', 202),
        ]);

        Mail::mailer('msgraph')->html('<p>x</p>', fn ($m) => $m->to('mario@example.test')->subject('Prova'));

        Http::assertSent(fn (Request $r) => $r->url() === 'https://graph.microsoft.com/v1.0/me/sendMail' && $r->hasHeader('Authorization', 'Bearer acc-2'));
        $this->assertSame('ref-2', MailOauthToken::query()->first()->refresh_token);
        $this->assertDatabaseHas('mail_send_logs', ['mailer' => 'msgraph', 'status' => 'sent']);
    }

    public function test_send_without_authorization_fails_with_clear_error(): void
    {
        Http::fake();

        $this->expectException(TransportException::class);
        $this->expectExceptionMessage('mail:authorize-graph');

        Mail::mailer('msgraph')->html('<p>x</p>', fn ($m) => $m->to('mario@example.test')->subject('Prova'));
    }

    public function test_command_two_steps_stores_tokens_after_login(): void
    {
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'acc-1', 'refresh_token' => 'ref-1', 'expires_in' => 3600]),
            'graph.microsoft.com/*' => Http::response(['userPrincipalName' => 'privacy@races.it', 'mail' => 'privacy@races.it']),
        ]);

        $this->artisan('mail:authorize-graph')->expectsOutputToContain('code_challenge')->assertSuccessful();
        $state = cache('msgraph.authorize.pending')['state'];

        $this->artisan('mail:authorize-graph', ['--callback' => "http://localhost:800/admin/oauth/callback/microsoft?code=abc&state={$state}"])->assertSuccessful();

        $this->assertSame('ref-1', MailOauthToken::query()->first()->refresh_token);
    }

    public function test_command_reports_microsoft_consent_error(): void
    {
        $this->artisan('mail:authorize-graph')->assertSuccessful();

        $this->artisan('mail:authorize-graph', ['--callback' => 'http://localhost:800/x?error=access_denied&error_description=AADSTS65001%3A+consent+required'])
            ->expectsOutputToContain('AADSTS65001')
            ->assertFailed();
        $this->assertDatabaseCount('mail_oauth_tokens', 0);
    }
}
