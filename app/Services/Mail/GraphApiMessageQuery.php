<?php

namespace App\Services\Mail;

use App\Models\MailAccount;
use Carbon\Carbon;
use DateTimeInterface;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Webklex\PHPIMAP\Message;

/**
 * Interrogazione in sola lettura dei messaggi di una casella con Microsoft Graph (/users/{casella}/...).
 * Elenca solo le intestazioni; il MIME completo ($value) di un messaggio si scarica quando serve,
 * cioè per i soli messaggi nuovi, e viene interpretato da Webklex come per IMAP.
 */
class GraphApiMessageQuery
{
    private const BASE_URL = 'https://graph.microsoft.com/v1.0/users';

    private const PAGE_SIZE = 100;

    private const MAX_MESSAGES = 500;

    private ?Carbon $since = null;

    private bool $unseen = false;

    public function __construct(
        private readonly MailAccount $account,
        private readonly GraphApplicationAuth $auth,
        private readonly string $folder,
    ) {}

    /**
     * Compatibilità con la query di webklex/php-imap: il corpo si scarica comunque solo su richiesta.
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
     * @return Collection<int, GraphApiMessage>
     */
    public function get(): Collection
    {
        return collect($this->listMessages())
            ->map(fn (array $data) => new GraphApiMessage($data, fn () => Message::fromString($this->fetchMime((string) $data['id']))))
            ->values();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function listMessages(): array
    {
        $messages = [];
        $url = $this->mailboxUrl().'/mailFolders/'.rawurlencode($this->folderId()).'/messages';
        $query = array_filter([
            '$select' => 'id,internetMessageId,subject,from,receivedDateTime',
            '$filter' => $this->filter(),
            '$orderby' => 'receivedDateTime desc',
            '$top' => self::PAGE_SIZE,
        ]);

        do {
            $response = $this->request()->get($url, $query);
            $this->ensureSuccessful($response);

            array_push($messages, ...$response->json('value', []));

            $url = $response->json('@odata.nextLink');
            $query = [];
        } while ($url && count($messages) < self::MAX_MESSAGES);

        return array_slice($messages, 0, self::MAX_MESSAGES);
    }

    private function fetchMime(string $id): string
    {
        $response = $this->request()->timeout(120)->get($this->mailboxUrl().'/messages/'.rawurlencode($id).'/$value');
        $this->ensureSuccessful($response);

        return $response->body();
    }

    private function filter(): ?string
    {
        $conditions = [];

        if ($this->since) {
            $conditions[] = 'receivedDateTime ge '.$this->since->copy()->utc()->format('Y-m-d\TH:i:s\Z');
        }

        if ($this->unseen) {
            $conditions[] = 'isRead eq false';
        }

        return $conditions === [] ? null : implode(' and ', $conditions);
    }

    private function folderId(): string
    {
        return strcasecmp($this->folder, 'INBOX') === 0 ? 'inbox' : $this->folder;
    }

    private function mailboxUrl(): string
    {
        return self::BASE_URL.'/'.rawurlencode((string) ($this->account->imap_username ?: $this->account->email_address));
    }

    private function request(): PendingRequest
    {
        return Http::withToken($this->auth->accessToken())->acceptJson()->timeout(30);
    }

    private function ensureSuccessful(Response $response): void
    {
        if ($response->successful()) {
            return;
        }

        if ($response->status() === 401) {
            $this->auth->forget();
        }

        $hint = in_array($response->status(), [401, 403], true)
            ? ": l'amministratore del tenant deve concedere all'app il ruolo Application Mail.Read limitato a questa casella"
            : '';

        throw new RuntimeException("MailAccount #{$this->account->id}: lettura Graph fallita ({$this->account->email_address}){$hint}. ".mb_substr(GraphApplicationAuth::errorMessage($response), 0, 300));
    }
}
