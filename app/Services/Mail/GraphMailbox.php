<?php

namespace App\Services\Mail;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Lettura della casella autorizzata in delega (Mail.Read) con Microsoft Graph,
 * alternativa a IMAP quando il rinnovo del token IMAP non è disponibile.
 * Restituisce oggetti con la stessa interfaccia minima usata dalla scansione
 * delle nomine firmate (mittente, id, data, allegati).
 */
class GraphMailbox
{
    private const URL = 'https://graph.microsoft.com/v1.0/me';

    public function __construct(private readonly GraphDelegatedAuth $auth) {}

    public function mailboxAddress(): string
    {
        return $this->auth->mailbox();
    }

    public function isAvailable(): bool
    {
        return $this->auth->isAuthorized();
    }

    /**
     * @return Collection<int, GraphMailMessage>
     */
    public function messagesSince(Carbon $since, int $limit = 100): Collection
    {
        $response = Http::withToken($this->auth->accessToken())->timeout(30)->get(self::URL.'/mailFolders/inbox/messages', [
            '$filter' => 'receivedDateTime ge '.$since->copy()->utc()->format('Y-m-d\TH:i:s\Z').' and hasAttachments eq true',
            '$select' => 'id,internetMessageId,subject,from,receivedDateTime,hasAttachments',
            '$orderby' => 'receivedDateTime desc',
            '$top' => $limit,
        ]);

        if (! $response->successful()) {
            throw new RuntimeException('Lettura Graph fallita ('.$response->status().'): '.mb_substr((string) $response->json('error.message'), 0, 200));
        }

        return collect($response->json('value', []))->map(fn (array $m) => new GraphMailMessage($m, fn (string $id) => $this->attachments($id)));
    }

    /**
     * @return array<int, array{name: string, content: string}>
     */
    private function attachments(string $messageId): array
    {
        $response = Http::withToken($this->auth->accessToken())->timeout(60)->get(self::URL.'/messages/'.rawurlencode($messageId).'/attachments');

        if (! $response->successful()) {
            throw new RuntimeException('Lettura allegati Graph fallita ('.$response->status().').');
        }

        return collect($response->json('value', []))
            ->filter(fn (array $a) => ($a['@odata.type'] ?? '') === '#microsoft.graph.fileAttachment' && isset($a['contentBytes']))
            ->map(fn (array $a) => ['name' => (string) $a['name'], 'content' => (string) base64_decode($a['contentBytes'])])
            ->values()
            ->all();
    }
}
