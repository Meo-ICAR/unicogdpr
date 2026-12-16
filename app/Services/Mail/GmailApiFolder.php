<?php

namespace App\Services\Mail;

use App\Models\MailAccount;

/**
 * Cartella (etichetta) Gmail: punto di partenza delle interrogazioni sui messaggi.
 */
class GmailApiFolder
{
    public function __construct(
        private readonly MailAccount $account,
        private readonly string $name,
    ) {}

    public function messages(): GmailApiMessageQuery
    {
        return new GmailApiMessageQuery($this->account, $this->name);
    }
}
