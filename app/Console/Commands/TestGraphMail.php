<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

#[Signature('mail:test-graph {to : Indirizzo a cui inviare la prova}')]
#[Description('Invia un\'email di prova con il mailer msgraph (Microsoft Graph); solo in ambiente locale o di staging')]
class TestGraphMail extends Command
{
    public function handle(): int
    {
        if (! app()->environment(['local', 'staging', 'testing'])) {
            $this->error('Comando disponibile solo in ambiente locale o di staging.');

            return self::FAILURE;
        }

        $to = (string) $this->argument('to');
        $mailbox = (string) config('services.msgraph.mailbox');

        try {
            Mail::mailer('msgraph')->html(
                '<p>Prova di invio con Microsoft Graph dalla casella '.e($mailbox).'.</p>',
                fn ($message) => $message->to($to)->subject('Prova invio UnicoGDPR (Microsoft Graph)')
            );
        } catch (Throwable $exception) {
            $this->error('Invio non riuscito: '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Email di prova inviata a {$to} da {$mailbox}. Controlla la cartella Posta inviata.");

        return self::SUCCESS;
    }
}
