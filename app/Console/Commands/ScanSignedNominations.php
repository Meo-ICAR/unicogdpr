<?php

namespace App\Console\Commands;

use App\Contracts\ImapConnector;
use App\Models\Document;
use App\Models\Employee;
use App\Models\MailAccount;
use App\Services\Drive\DocumentDriveSync;
use App\Services\Mail\GraphDelegatedAuth;
use App\Services\Mail\GraphMailbox;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ScanSignedNominations extends Command
{
    private const NOMINA_INCARICATO_TYPE_ID = 20;

    protected $signature = 'nomine:scan-signed
        {--company= : UUID opzionale del tenant}
        {--days=14 : Finestra di giorni da scansionare}
        {--dry-run : Mostra gli abbinamenti senza modificare nulla}';

    protected $description = 'Legge le caselle dei tenant con nomine in attesa di firma e registra i PDF firmati ricevuti dai dipendenti (Drive, record Document, media "firmato")';

    public function handle(ImapConnector $connections): int
    {
        $accounts = MailAccount::withoutGlobalScopes()
            ->where('is_active', true)
            ->where('type', 'email')
            ->when($this->option('company'), fn ($q) => $q->where('company_id', $this->option('company')))
            ->get()
            ->filter(fn (MailAccount $a) => $this->pendingNominations($a->company_id)->isNotEmpty());

        if ($accounts->isEmpty()) {
            $this->info('Nessuna casella con nomine in attesa di firma.');

            return self::SUCCESS;
        }

        $since = now()->subDays((int) $this->option('days'));
        $registered = 0;

        foreach ($accounts as $account) {
            $this->line("Casella [{$account->name}] ({$account->email_address})");

            try {
                $messages = $this->readMessages($account, $connections, $since);
            } catch (\Throwable $e) {
                $this->error('  Lettura fallita: '.mb_substr($e->getMessage(), 0, 200));
                Log::warning('Scansione nomine firmate: lettura casella fallita', ['mail_account_id' => $account->id, 'error' => $e->getMessage()]);

                continue;
            }

            foreach ($messages as $message) {
                $registered += $this->processMessage($message, $account);
            }
        }

        $this->info("Nomine firmate registrate: {$registered}.");

        return self::SUCCESS;
    }

    /**
     * Preferisce Microsoft Graph (delegato, Mail.Read) se la casella è quella
     * autorizzata con mail:authorize-graph; altrimenti usa IMAP.
     *
     * @return iterable<int, object>
     */
    private function readMessages(MailAccount $account, ImapConnector $connections, Carbon $since): iterable
    {
        $graph = new GraphMailbox(app(GraphDelegatedAuth::class));

        if (Str::lower((string) $account->email_address) === Str::lower($graph->mailboxAddress()) && $graph->isAvailable()) {
            try {
                return $graph->messagesSince($since);
            } catch (\Throwable $e) {
                $this->warn('  Graph non disponibile, provo con IMAP: '.mb_substr($e->getMessage(), 0, 120));
            }
        }

        $client = $connections->make($account);
        $client->connect();

        return $client->getFolder('INBOX')->messages()->since($since)->get();
    }

    /**
     * @return Collection<int, Document>
     */
    private function pendingNominations(string $companyId)
    {
        return Document::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('document_type_id', self::NOMINA_INCARICATO_TYPE_ID)
            ->where('documentable_type', 'employee')
            ->where('is_signed', false)
            ->whereIn('status', ['pending', 'approved'])
            ->get();
    }

    private function processMessage(object $message, MailAccount $account): int
    {
        $sender = Str::lower((string) ($message->getFrom()[0]->mail ?? ''));

        if ($sender === '' || $sender === Str::lower((string) $account->email_address) || ! $message->hasAttachments()) {
            return 0;
        }

        $count = 0;

        foreach ($message->getAttachments() as $attachment) {
            $name = (string) $attachment->getName();
            $content = (string) $attachment->getContent();

            if (! Str::endsWith(Str::lower($name), '.pdf') || ! str_starts_with($content, '%PDF')) {
                continue;
            }

            $document = $this->matchDocument($account->company_id, $sender, $name);

            if (! $document) {
                $this->warn("  Non abbinato: {$name} (da {$sender})");

                continue;
            }

            $employee = Employee::withoutGlobalScopes()->find($document->documentable_id);
            $this->line("  {$name} ({$sender}) → nomina di {$employee?->full_name} [doc {$document->id}]");

            if ($this->option('dry-run')) {
                continue;
            }

            $this->register($document, $employee, $content, $name, (string) $message->getMessageId(), $this->messageDate($message));
            $count++;
        }

        return $count;
    }

    private function matchDocument(string $companyId, string $sender, string $fileName): ?Document
    {
        $pending = $this->pendingNominations($companyId);
        $employees = Employee::withoutGlobalScopes()->whereIn('id', $pending->pluck('documentable_id'))->get();

        $employee = $employees->first(fn (Employee $e) => Str::lower((string) $e->email) === $sender)
            ?? $employees->first(fn (Employee $e) => str_contains(Str::slug(pathinfo($fileName, PATHINFO_FILENAME)), Str::slug($e->full_name)));

        if (! $employee) {
            return null;
        }

        return $pending->where('documentable_id', $employee->id)->sortByDesc('emitted_at')->first();
    }

    private function register(Document $document, ?Employee $employee, string $content, string $name, string $messageId, Carbon $receivedAt): void
    {
        $tmp = tempnam(sys_get_temp_dir(), 'nomina_');
        file_put_contents($tmp, $content);

        try {
            if (preg_match('~/d/([^/?]+)~', (string) $document->document_url, $m)) {
                try {
                    app(DocumentDriveSync::class)->replaceFileContents($m[1], $content);
                } catch (\Throwable $e) {
                    $this->warn('  Drive non aggiornato: '.mb_substr($e->getMessage(), 0, 150));
                    Log::warning('Nomina firmata: aggiornamento Drive fallito', ['document_id' => $document->id, 'error' => $e->getMessage()]);
                }
            }

            $document->addMedia($tmp)
                ->usingFileName('Nomina Incaricato firmata - '.($employee?->full_name ?? $document->id).'.pdf')
                ->withCustomProperties(['source_message_id' => trim($messageId, '<> '), 'source_file' => $name])
                ->toMediaCollection('firmato', 'documenti');

            $document->update([
                'status' => 'approved',
                'is_signed' => true,
                'signed_at' => $receivedAt,
                'delivered_at' => $document->delivered_at ?? $receivedAt,
            ]);
        } finally {
            @unlink($tmp);
        }
    }

    private function messageDate(object $message): Carbon
    {
        try {
            return Carbon::parse((string) $message->getDate());
        } catch (\Throwable) {
            return now();
        }
    }
}
