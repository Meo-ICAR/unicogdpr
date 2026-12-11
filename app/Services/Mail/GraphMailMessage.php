<?php

namespace App\Services\Mail;

use Closure;

/**
 * Messaggio Graph con l'interfaccia minima dei messaggi IMAP usata dalla scansione.
 */
class GraphMailMessage
{
    /**
     * @param  array<string, mixed>  $data
     * @param  Closure(string): array<int, array{name: string, content: string}>  $loadAttachments
     */
    public function __construct(private readonly array $data, private readonly Closure $loadAttachments) {}

    /**
     * @return array<int, object>
     */
    public function getFrom(): array
    {
        return [(object) ['mail' => (string) data_get($this->data, 'from.emailAddress.address', ''), 'personal' => (string) data_get($this->data, 'from.emailAddress.name', '')]];
    }

    public function hasAttachments(): bool
    {
        return (bool) ($this->data['hasAttachments'] ?? false);
    }

    /**
     * @return array<int, object>
     */
    public function getAttachments(): array
    {
        return array_map(fn (array $a) => new class($a['name'], $a['content'])
        {
            public function __construct(private string $name, private string $content) {}

            public function getName(): string
            {
                return $this->name;
            }

            public function getContent(): string
            {
                return $this->content;
            }
        }, ($this->loadAttachments)((string) $this->data['id']));
    }

    public function getMessageId(): string
    {
        return (string) ($this->data['internetMessageId'] ?? $this->data['id'] ?? '');
    }

    public function getDate(): string
    {
        return (string) ($this->data['receivedDateTime'] ?? '');
    }
}
