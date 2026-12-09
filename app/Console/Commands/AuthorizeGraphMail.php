<?php

namespace App\Console\Commands;

use App\Services\Mail\GraphDelegatedAuth;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use RuntimeException;

#[Signature('mail:authorize-graph {--callback= : Indirizzo di ritorno ricevuto dopo il login (secondo passo)}')]
#[Description('Autorizza una sola volta l\'invio con Microsoft Graph come privacy@races.it (accesso utente, flusso delegato)')]
class AuthorizeGraphMail extends Command
{
    private const PENDING_KEY = 'msgraph.authorize.pending';

    public function handle(GraphDelegatedAuth $auth): int
    {
        $returned = (string) $this->option('callback');

        if ($returned === '') {
            return $this->startLogin($auth);
        }

        $pending = Cache::pull(self::PENDING_KEY);

        if (! is_array($pending)) {
            $this->error('Nessun accesso in corso (o scaduto dopo 30 minuti): rilancia php artisan mail:authorize-graph e usa il nuovo link.');

            return self::FAILURE;
        }

        parse_str((string) parse_url(trim($returned), PHP_URL_QUERY), $query);

        if (isset($query['error'])) {
            $this->error('Microsoft ha risposto con un errore: '.$query['error'].' — '.mb_substr((string) ($query['error_description'] ?? ''), 0, 300));
            $this->line('Se è "admin approval required" (AADSTS90094, AADSTS65001, AADSTS650056) serve un amministratore del tenant: non è un errore dell\'app.');

            return self::FAILURE;
        }

        if (blank($query['code'] ?? null) || ! hash_equals($pending['state'], (string) ($query['state'] ?? ''))) {
            $this->error('Indirizzo non valido: manca il codice o lo stato non corrisponde.');

            return self::FAILURE;
        }

        try {
            $token = $auth->complete((string) $query['code'], $pending['verifier']);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Autorizzazione salvata per {$token->user_principal_name}. Prova con: php artisan mail:test-graph <indirizzo>");

        return self::SUCCESS;
    }

    /**
     * Primo passo: genera il link di login (contiene solo state e code_challenge, si può condividere) e ricorda state e verifier per 30 minuti.
     */
    private function startLogin(GraphDelegatedAuth $auth): int
    {
        try {
            $begin = $auth->begin();
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        Cache::put(self::PENDING_KEY, ['state' => $begin['state'], 'verifier' => $begin['verifier']], now()->addMinutes(30));

        $this->line('1. Apri questo indirizzo nel browser e accedi come '.$auth->mailbox().', poi accetta le autorizzazioni (valido 30 minuti):');
        $this->newLine();
        $this->line($begin['url']);
        $this->newLine();
        $this->line('2. Il browser verrà reindirizzato a una pagina che può non aprirsi: va bene. Copia l\'indirizzo completo dalla barra (contiene code=..., vale come una password per pochi minuti: non condividerlo) e lancia sul server:');
        $this->line('   php artisan mail:authorize-graph --callback="<indirizzo copiato>"');

        return self::SUCCESS;
    }
}
