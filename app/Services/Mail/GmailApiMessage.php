<?php

namespace App\Services\Mail;

use Webklex\PHPIMAP\Message;

/**
 * Messaggio Gmail con l'interfaccia dei messaggi IMAP di Webklex (getFrom, getSubject,
 * getTextBody, getAttachments, getHeader, getRawBody, ...) delegata al messaggio interpretato.
 *
 * L'accesso è di sola lettura (gmail.readonly): non si può segnare un messaggio come letto,
 * quindi setFlag() non modifica nulla. I consumatori deduplicano già per Message-Id.
 *
 * @mixin Message
 */
class GmailApiMessage
{
    public function __construct(private readonly Message $message) {}

    /**
     * Compatibilità con webklex/php-imap: il messaggio è già completo.
     */
    public function parseBody(): static
    {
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
        return $this->message->{$method}(...$arguments);
    }
}
