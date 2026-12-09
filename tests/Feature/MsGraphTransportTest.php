<?php

namespace Tests\Feature;

use App\Models\MailSendLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Sleep;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class MsGraphTransportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.msgraph' => ['tenant_id' => 'tenant-1', 'client_id' => 'client-1', 'client_secret' => 'segreto', 'mailbox' => 'privacy@races.it', 'mode' => 'application']]);
        Cache::flush();
        Sleep::fake();
    }

    private function send(string $to = 'mario@example.test'): void
    {
        Mail::mailer('msgraph')->html('<p>Nomina</p>', fn ($message) => $message
            ->to($to)
            ->cc('cc@example.test')
            ->subject('Nomina incaricato')
            ->attachData('%PDF-1.4 prova', 'nomina.pdf', ['mime' => 'application/pdf']));
    }

    public function test_it_requests_and_caches_the_token_and_posts_the_message_with_attachment(): void
    {
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'tok-1', 'expires_in' => 3600]),
            'graph.microsoft.com/*' => Http::response('', 202),
        ]);

        $this->send();
        $this->send('altro@example.test');

        Http::assertSentCount(3);
        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'tenant-1/oauth2/v2.0/token')
            && $request['grant_type'] === 'client_credentials'
            && $request['scope'] === 'https://graph.microsoft.com/.default');
        Http::assertSent(function (Request $request): bool {
            if (! str_ends_with($request->url(), '/users/privacy%40races.it/sendMail') || $request->header('Authorization')[0] !== 'Bearer tok-1') {
                return false;
            }

            $message = $request['message'];

            return $request['saveToSentItems'] === true
                && $message['subject'] === 'Nomina incaricato'
                && $message['body']['contentType'] === 'HTML'
                && $message['toRecipients'][0]['emailAddress']['address'] === 'mario@example.test'
                && $message['ccRecipients'][0]['emailAddress']['address'] === 'cc@example.test'
                && $message['attachments'][0]['@odata.type'] === '#microsoft.graph.fileAttachment'
                && $message['attachments'][0]['name'] === 'nomina.pdf'
                && $message['attachments'][0]['contentBytes'] === base64_encode('%PDF-1.4 prova');
        });
        $this->assertSame(2, MailSendLog::query()->where('status', 'sent')->count());
        $this->assertSame(1, MailSendLog::query()->first()->attachments_count);
    }

    public function test_an_expired_token_is_renewed_once_after_a_401(): void
    {
        Http::fake([
            'login.microsoftonline.com/*' => Http::sequence()
                ->push(['access_token' => 'vecchio', 'expires_in' => 3600])
                ->push(['access_token' => 'nuovo', 'expires_in' => 3600]),
            'graph.microsoft.com/*' => Http::sequence()
                ->push(['error' => ['code' => 'InvalidAuthenticationToken', 'message' => 'scaduto']], 401)
                ->push('', 202),
        ]);

        $this->send();

        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'sendMail') && $request->header('Authorization')[0] === 'Bearer nuovo');
        $this->assertSame('sent', MailSendLog::query()->value('status'));
    }

    public function test_a_403_is_reported_and_logged_without_leaking_secrets(): void
    {
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'tok-1', 'expires_in' => 3600]),
            'graph.microsoft.com/*' => Http::response(['error' => ['code' => 'ErrorAccessDenied', 'message' => 'Access is denied by policy']], 403),
        ]);

        try {
            $this->send();
            $this->fail('Attesa una TransportException');
        } catch (TransportException $exception) {
            $this->assertStringContainsString('HTTP 403', $exception->getMessage());
            $this->assertStringContainsString('ErrorAccessDenied', $exception->getMessage());
            $this->assertStringNotContainsString('segreto', $exception->getMessage());
        }

        $log = MailSendLog::query()->first();
        $this->assertSame('failed', $log->status);
        $this->assertStringNotContainsString('tok-1', (string) $log->error);
    }

    public function test_a_429_waits_for_retry_after_and_then_succeeds(): void
    {
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'tok-1', 'expires_in' => 3600]),
            'graph.microsoft.com/*' => Http::sequence()
                ->push('', 429, ['Retry-After' => '7'])
                ->push('', 202),
        ]);

        $this->send();

        Sleep::assertSleptTimes(1);
        $this->assertSame('sent', MailSendLog::query()->value('status'));
    }

    public function test_an_attachment_over_the_limit_is_refused_with_a_clear_error(): void
    {
        Http::fake(['login.microsoftonline.com/*' => Http::response(['access_token' => 'tok-1', 'expires_in' => 3600])]);

        $this->expectException(TransportException::class);
        $this->expectExceptionMessage('oltre il limite di 3 MB');

        Mail::mailer('msgraph')->html('x', fn ($message) => $message
            ->to('mario@example.test')
            ->subject('Grande')
            ->attachData(str_repeat('a', 3 * 1024 * 1024 + 1), 'grande.pdf', ['mime' => 'application/pdf']));
    }

    public function test_missing_configuration_fails_before_any_request(): void
    {
        config(['services.msgraph.client_secret' => null]);
        Http::fake();

        $this->expectException(TransportException::class);
        $this->expectExceptionMessage('manca client_secret');

        $this->send();
    }

    public function test_the_test_command_sends_through_the_msgraph_mailer(): void
    {
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'tok-1', 'expires_in' => 3600]),
            'graph.microsoft.com/*' => Http::response('', 202),
        ]);

        $this->artisan('mail:test-graph', ['to' => 'prova@example.test'])
            ->expectsOutputToContain('Email di prova inviata a prova@example.test')
            ->assertExitCode(0);
    }
}
