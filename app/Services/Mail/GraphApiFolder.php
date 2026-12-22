<?php

namespace App\Services\Mail;

use App\Models\MailAccount;

/**
 * Cartella di posta Microsoft Graph: punto di partenza delle interrogazioni sui messaggi.
 */
class GraphApiFolder
{
    public function __construct(
        private readonly MailAccount $account,
        private readonly GraphApplicationAuth $auth,
        private readonly string $name,
    ) {}

    public function messages(): GraphApiMessageQuery
    {
        return new GraphApiMessageQuery($this->account, $this->auth, $this->name);
    }
}
