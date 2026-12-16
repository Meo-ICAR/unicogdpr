<?php

namespace Tests\Feature;

use App\Models\MailAccount;
use App\Services\Mail\GmailApiClient;
use App\Services\Mail\ImapConnectionFactory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GmailApiClientTest extends TestCase
{
    use RefreshDatabase;

    private function raw(): string
    {
        return "From: Mario Rossi <mario@example.com>\r\nTo: privacy@example.org\r\nSubject: Richiesta accesso\r\nMessage-ID: <abc@example.com>\r\nDate: Mon, 14 Dec 2026 10:00:00 +0000\r\nContent-Type: text/plain; charset=UTF-8\r\n\r\nCiao, vorrei accedere ai miei dati.";
    }

    public function test_factory_returns_gmail_api_client_for_google_oauth_account(): void
    {
        $account = MailAccount::factory()->oauth('google')->create(['token_expires_at' => now()->addHour()]);

        $this->assertInstanceOf(GmailApiClient::class, (new ImapConnectionFactory)->make($account));
    }

    public function test_reads_messages_with_read_only_gmail_api(): void
    {
        $raw = rtrim(strtr(base64_encode($this->raw()), '+/', '-_'), '=');
        Http::fake([
            'gmail.googleapis.com/gmail/v1/users/me/messages?*' => Http::response(['messages' => [['id' => 'm1']]]),
            'gmail.googleapis.com/gmail/v1/users/me/messages/m1*' => Http::response(['id' => 'm1', 'raw' => $raw]),
        ]);
        $account = MailAccount::factory()->oauth('google')->create(['token_expires_at' => now()->addHour()]);

        $client = (new ImapConnectionFactory)->make($account);
        $client->connect();
        $messages = $client->getFolder('INBOX')->messages()->since(now()->subDay())->get();

        $this->assertCount(1, $messages);
        $message = $messages->first();
        $this->assertSame('mario@example.com', $message->getFrom()->first()->mail);
        $this->assertSame('Richiesta accesso', (string) $message->getSubject());
        $this->assertStringContainsString('vorrei accedere', (string) $message->getTextBody());
        $this->assertTrue($message->setFlag('Seen'));

        Http::assertSent(fn ($r) => $r->hasHeader('Authorization') && $r->method() === 'GET');
        Http::assertNotSent(fn ($r) => $r->method() !== 'GET');
    }
}
