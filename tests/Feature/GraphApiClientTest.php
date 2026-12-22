<?php

namespace Tests\Feature;

use App\Models\MailAccount;
use App\Services\Mail\GraphApiClient;
use App\Services\Mail\ImapConnectionFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class GraphApiClientTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.msgraph' => ['tenant_id' => 'tenant-1', 'client_id' => 'client-1', 'client_secret' => 'segreto']]);
        Cache::flush();
    }

    private function mime(): string
    {
        return "From: Mario Rossi <mario@example.com>\r\nTo: privacy@races.it\r\nSubject: Richiesta accesso\r\nMessage-ID: <abc@example.com>\r\nDate: Mon, 14 Dec 2026 10:00:00 +0000\r\nContent-Type: text/plain; charset=UTF-8\r\n\r\nCiao, vorrei accedere ai miei dati.";
    }

    private function account(): MailAccount
    {
        return MailAccount::factory()->graphApplication()->create([
            'email_address' => 'privacy@races.it',
            'imap_username' => 'privacy@races.it',
        ]);
    }

    public function test_factory_returns_graph_client_for_application_permission_account(): void
    {
        $this->assertInstanceOf(GraphApiClient::class, (new ImapConnectionFactory)->make($this->account()));
    }

    public function test_lists_headers_and_downloads_the_mime_only_when_the_body_is_needed(): void
    {
        Http::fake([
            'login.microsoftonline.com/tenant-1/*' => Http::response(['access_token' => 'app-token', 'expires_in' => 3600]),
            'graph.microsoft.com/v1.0/users/*/mailFolders/inbox/messages*' => Http::response(['value' => [[
                'id' => 'm1',
                'internetMessageId' => '<abc@example.com>',
                'subject' => 'Richiesta accesso',
                'from' => ['emailAddress' => ['address' => 'mario@example.com', 'name' => 'Mario Rossi']],
                'receivedDateTime' => '2026-12-14T10:00:00Z',
            ]]]),
            'graph.microsoft.com/v1.0/users/*/messages/m1/$value' => Http::response($this->mime()),
        ]);

        $client = (new ImapConnectionFactory)->make($this->account());
        $client->connect();
        $message = $client->getFolder('INBOX')->messages()->since(now()->subDay())->setFetchBody(false)->get()->sole();

        $this->assertSame('mario@example.com', $message->getFrom()[0]->mail);
        $this->assertSame('<abc@example.com>', $message->getMessageId());
        Http::assertNotSent(fn ($request) => str_ends_with($request->url(), '/$value'));

        $message->parseBody();

        $this->assertStringContainsString('vorrei accedere', (string) $message->getTextBody());
        $this->assertTrue($message->setFlag('Seen'));
        Http::assertSent(fn ($request) => str_contains($request->url(), '/users/privacy%40races.it/')
            && $request->hasHeader('Authorization', 'Bearer app-token'));
        Http::assertSent(fn ($request) => str_contains(urldecode($request->url()), 'receivedDateTime ge '));
        Http::assertNotSent(fn ($request) => str_contains($request->url(), 'graph.microsoft.com') && $request->method() !== 'GET');
    }

    public function test_missing_mail_read_role_explains_what_the_tenant_admin_must_do(): void
    {
        Http::fake([
            'login.microsoftonline.com/*' => Http::response(['access_token' => 'app-token', 'expires_in' => 3600]),
            'graph.microsoft.com/*' => Http::response(['error' => ['code' => 'ErrorAccessDenied', 'message' => 'Access is denied.']], 403),
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Application Mail.Read');

        (new ImapConnectionFactory)->make($this->account())->getFolder('INBOX')->messages()->get();
    }
}
