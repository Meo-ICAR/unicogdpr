<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Throwable;

#[Signature('mail:check-graph-secret')]
#[Description('Avvisa via email quando il segreto client di Microsoft Graph sta per scadere')]
class CheckGraphSecretExpiry extends Command
{
    /** Giorni di preavviso: l'avviso parte a queste soglie (e ogni giorno nell'ultima settimana). */
    private const THRESHOLDS = [60, 30, 14];

    public function handle(): int
    {
        $raw = config('services.msgraph.secret_expires_at');

        if (blank($raw)) {
            $this->warn('MS_GRAPH_SECRET_EXPIRES non impostata: nessun controllo possibile.');

            return self::SUCCESS;
        }

        $expires = Carbon::parse($raw)->endOfDay();
        $days = (int) now()->startOfDay()->diffInDays($expires->copy()->startOfDay(), false);

        if ($days > max(self::THRESHOLDS) || (! in_array($days, self::THRESHOLDS, true) && $days > 7)) {
            $this->info("Segreto valido ancora {$days} giorni.");

            return self::SUCCESS;
        }

        $to = config('services.msgraph.alert_to') ?: config('services.msgraph.mailbox');
        $subject = $days < 0
            ? 'URGENTE: segreto Microsoft Graph di UnicoGDPR scaduto'
            : "Segreto Microsoft Graph di UnicoGDPR in scadenza tra {$days} giorni";
        $body = "Il segreto client dell'app UnicoOAM (invio da ".config('services.msgraph.mailbox').') '
            .($days < 0 ? 'è scaduto il ' : 'scade il ').$expires->format('d/m/Y').".\n\n"
            ."Senza rinnovo l'invio delle email dalla casella si interrompe.\n"
            ."Procedura: crea un nuovo segreto in Entra ID (Registrazioni app > Certificati e segreti), aggiorna MS_GRAPH_CLIENT_SECRET "
            ."e MS_GRAPH_SECRET_EXPIRES nel .env, esegui php artisan config:clear e mail:test-graph, poi elimina il vecchio segreto (docs/mail-graph.md).\n";

        try {
            Mail::mailer('msgraph')->raw($body, fn ($m) => $m->to($to)->subject($subject));
        } catch (Throwable $e) {
            $this->error('Avviso non inviato: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info("Avviso inviato a {$to} ({$days} giorni alla scadenza).");

        return self::SUCCESS;
    }
}
