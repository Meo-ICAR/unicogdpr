<?php

namespace App\Services\Mail;

use App\Models\MailAccount;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Webklex\PHPIMAP\Message;

/**
 * Interrogazione in sola lettura dei messaggi Gmail (users.messages.list + get?format=raw).
 * Ogni messaggio grezzo (RFC 822) viene interpretato da Webklex, così mittente, oggetto,
 * corpo, allegati e intestazioni hanno gli stessi metodi dei messaggi IMAP.
 */
class GmailApiMessageQuery
{
    private const BASE_URL = 'https://gmail.googleapis.com/gmail/v1/users/me/messages';

    private const PAGE_SIZE = 100;

    private const MAX_MESSAGES = 500;

    private ?Carbon $since = null;

    private bool $unseen = false;

    public function __construct(
        private readonly MailAccount $account,
        private readonly string $folder,
    ) {}

    /**
     * Compatibilità con la query di webklex/php-imap: il corpo è già scaricato con il messaggio.
     */
    public function setFetchBody(bool $fetch): static
    {
        return $this;
    }

    public function since(DateTimeInterface|string $date): static
    {
        $this->since = Carbon::parse($date);

        return $this;
    }

    public function unseen(): static
    {
        $this->unseen = true;

        return $this;
    }

    /**
     * @return Collection<int, GmailApiMessage>
     */
    public function get(): Collection
    {
        return collect($this->listIds())
            ->map(fn (string $id) => new GmailApiMessage(Message::fromString($this->fetchRaw($id))))
            ->values();
    }

    /**
     * @return array<int, string>
     */
    private function listIds(): array
    {
        $ids = [];
        $pageToken = null;

        do {
            $response = $this->request()->get(self::BASE_URL, array_filter([
                'q' => $this->searchQuery(),
                'maxResults' => self::PAGE_SIZE,
                'pageToken' => $pageToken,
            ]));

            $this->ensureSuccessful($response->status(), (string) $response->json('error.message'));

            foreach ($response->json('messages', []) as $message) {
                $ids[] = (string) $message['id'];
            }

            $pageToken = $response->json('nextPageToken');
        } while ($pageToken && count($ids) < self::MAX_MESSAGES);

        return array_slice($ids, 0, self::MAX_MESSAGES);
    }

    private function fetchRaw(string $id): string
    {
        $response = $this->request()->get(self::BASE_URL.'/'.rawurlencode($id), ['format' => 'raw']);

        $this->ensureSuccessful($response->status(), (string) $response->json('error.message'));

        return (string) base64_decode(strtr((string) $response->json('raw'), '-_', '+/'));
    }

    private function searchQuery(): string
    {
        $parts = [strcasecmp($this->folder, 'INBOX') === 0 ? 'in:inbox' : 'label:'.$this->folder];

        if ($this->since) {
            $parts[] = 'after:'.$this->since->copy()->utc()->timestamp;
        }

        if ($this->unseen) {
            $parts[] = 'is:unread';
        }

        return implode(' ', $parts);
    }

    private function request(): PendingRequest
    {
        return Http::withToken((string) $this->account->access_token)->timeout(30);
    }

    private function ensureSuccessful(int $status, string $error): void
    {
        if ($status === 401) {
            throw new RuntimeException("MailAccount #{$this->account->id}: Gmail ha rifiutato il token (401): serve ricollegare l'account.");
        }

        if ($status < 200 || $status >= 300) {
            throw new RuntimeException("Lettura Gmail fallita ({$status}): ".mb_substr($error, 0, 200));
        }
    }
}
