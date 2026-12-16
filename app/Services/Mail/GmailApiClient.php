<?php

namespace App\Services\Mail;

use App\Models\MailAccount;

/**
 * Client di SOLA LETTURA per la Gmail API (scope gmail.readonly), con la stessa
 * interfaccia minima del client IMAP (Webklex) usata da job e comandi:
 * connect() e getFolder('INBOX')->messages()->since()/unseen()->get().
 *
 * Il token è già stato rinnovato da ImapConnectionFactory prima di costruire il client.
 */
class GmailApiClient
{
    public function __construct(private readonly MailAccount $account) {}

    public function connect(): static
    {
        return $this;
    }

    public function disconnect(): static
    {
        return $this;
    }

    public function getFolder(string $name): GmailApiFolder
    {
        return new GmailApiFolder($this->account, $name);
    }
}
