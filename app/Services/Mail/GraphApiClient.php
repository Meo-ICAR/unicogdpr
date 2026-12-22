<?php

namespace App\Services\Mail;

use App\Models\MailAccount;

/**
 * Client di SOLA LETTURA per Microsoft Graph con permesso applicativo (Mail.Read limitato alla casella
 * dall'amministratore del tenant), con la stessa interfaccia minima del client IMAP (Webklex) usata da
 * job e comandi: connect() e getFolder('INBOX')->messages()->since()->get().
 */
class GraphApiClient
{
    public function __construct(
        private readonly MailAccount $account,
        private readonly GraphApplicationAuth $auth,
    ) {}

    public function connect(): static
    {
        return $this;
    }

    public function disconnect(): static
    {
        return $this;
    }

    public function getFolder(string $name): GraphApiFolder
    {
        return new GraphApiFolder($this->account, $this->auth, $name);
    }
}
