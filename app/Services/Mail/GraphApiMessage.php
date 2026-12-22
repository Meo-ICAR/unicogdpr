<?php

namespace App\Services\Mail;

use Closure;
use Webklex\PHPIMAP\Message;

/**
 * Messaggio Microsoft Graph con l'interfaccia dei messaggi IMAP di Webklex. Mittente, Message-Id, oggetto
 * e data arrivano dall'elenco; il resto (corpo, allegati, intestazioni) dal MIME completo, scaricato
 * alla prima richiesta (parseBody() o un altro metodo) e interpretato da Webklex.
 *
 * L'accesso è di sola lettura: setFlag() non modifica nulla. I consumatori deduplicano già per Message-Id.
 *
 * @mixin Message
 */
class GraphApiMessage
{
    private ?Message $message = null;

    /**
     * @param  array<string, mixed>  $data
     * @param  Closure(): Message  $loadMessage
     */
    public function __construct(private readonly array $data, private readonly Closure $loadMessage) {}

    /**
     * @return array<int, object{mail: string, personal: string}>|mixed
     */
    public function getFrom(): mixed
    {
        if ($this->message) {
            return $this->message->getFrom();
        }

        return [(object) [
            'mail' => (string) data_get($this->data, 'from.emailAddress.address', ''),
            'personal' => (string) data_get($this->data, 'from.emailAddress.name', ''),
        ]];
    }

    public function getMessageId(): mixed
    {
        return $this->message ? $this->message->getMessageId() : (string) ($this->data['internetMessageId'] ?? '');
    }

    public function getSubject(): mixed
    {
        return $this->message ? $this->message->getSubject() : (string) ($this->data['subject'] ?? '');
    }

    public function getDate(): mixed
    {
        return $this->message ? $this->message->getDate() : (string) ($this->data['receivedDateTime'] ?? '');
    }

    public function parseBody(): static
    {
        $this->message();

        return $this;
    }

    public function setFlag(array|string $flag): bool
    {
        return true;
    }

    /**
     * @param  array<int, mixed>  $arguments
     */
    public function __call(string $method, array $arguments): mixed
    {
        return $this->message()->{$method}(...$arguments);
    }

    private function message(): Message
    {
        return $this->message ??= ($this->loadMessage)();
    }
}
