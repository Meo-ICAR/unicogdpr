<?php

namespace Tests\Feature;

use App\Models\MailOauthToken;
use App\Services\Mail\GraphDelegatedAuth;
use App\Services\Mail\GraphMailbox;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GraphMailboxTest extends TestCase
{
    use DatabaseTransactions;

    public function test_legge_messaggi_e_allegati_pdf_in_delega(): void
    {
        MailOauthToken::factory()->create(['mailbox' => 'privacy@example.test', 'access_token' => 'tok', 'access_token_expires_at' => now()->addHour()]);
        Http::fake([
            '*/me/mailFolders/inbox/messages*' => Http::response(['value' => [[
                'id' => 'AAA', 'internetMessageId' => '<m@x>', 'hasAttachments' => true,
                'receivedDateTime' => '2026-12-11T09:00:00Z', 'from' => ['emailAddress' => ['address' => 'mario@example.test', 'name' => 'Mario']],
            ]]]),
            '*/me/messages/AAA/attachments' => Http::response(['value' => [
                ['@odata.type' => '#microsoft.graph.fileAttachment', 'name' => 'firmata.pdf', 'contentBytes' => base64_encode('%PDF-1.4')],
            ]]),
        ]);

        $box = new GraphMailbox(new GraphDelegatedAuth(['mailbox' => 'privacy@example.test', 'tenant_id' => 't', 'client_id' => 'c', 'client_secret' => 's']));
        $message = $box->messagesSince(now()->subDay())->first();

        $this->assertSame('mario@example.test', $message->getFrom()[0]->mail);
        $this->assertSame('%PDF-1.4', $message->getAttachments()[0]->getContent());
    }
}
