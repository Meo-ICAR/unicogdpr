<?php

namespace App\Console\Commands;

use App\Models\ClientController;
use App\Models\Company;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\ExternalProcessor;
use App\Models\ProcessingActivity;
use App\Services\DocumentGeneratorService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GeneraDocumentiGovernance extends Command
{
    /**
     * @var string
     */
    protected $signature = 'governance:genera-documenti
        {--company-vat=04488440407 : Partita IVA della società}
        {--mandante= : Nome del mandante (client_controller) della società}
        {--servizio= : Nome del fornitore che svolge tutta l\'operatività}
        {--dpo= : Testo che identifica il DPO nei documenti}
        {--apply : Scrive i PDF e i Document (senza questa opzione è una simulazione)}';

    /**
     * @var string
     */
    protected $description = 'Genera la documentazione Data Protection (governance, registro, procedure, istruzioni, formazione, informativa) per una società senza dipendenti che si avvale di una società di servizio';

    /** @var array<string, array{0: string, 1: string, 2: string}> vista => [nome tipo documento, etichetta, nome file] */
    private const DOCUMENTS = [
        'modello-organizzativo' => ['Modello organizzativo Data Protection', 'Modello organizzativo e governance Data Protection', 'modello-organizzativo'],
        'registro-trattamenti' => ['Registro dei Trattamenti', 'Registro delle attività di trattamento', 'registro-trattamenti'],
        'policy-misure' => ['Procedura di Sicurezza', 'Policy misure tecniche e organizzative', 'policy-misure'],
        'procedura-data-breach' => ['Procedura Data Breach', 'Procedura gestione data breach', 'procedura-data-breach'],
        'procedura-diritti-interessati' => ['Procedura diritti degli interessati', 'Procedura diritti degli interessati', 'procedura-diritti-interessati'],
        'procedura-responsabili' => ['Procedura valutazione responsabili', 'Procedura valutazione responsabili e sub-responsabili', 'procedura-responsabili'],
        'istruzioni-autorizzati' => ['Istruzioni alle persone autorizzate', 'Istruzioni alle persone autorizzate', 'istruzioni-autorizzati'],
        'registro-formazione' => ['Registro Formazione', 'Registro formazione Data Protection', 'registro-formazione'],
        'informativa-privacy' => ['Informativa Privacy', 'Informativa privacy', 'informativa-privacy'],
    ];

    /** @var array<string, array{0: string, 1: string, 2: string}> chiave => [metodo, nome tipo documento, etichetta] */
    private const SUPPLIER_DOCUMENTS = [
        'nomina' => ['generateNominaResponsabileEsterno', 'Nomina Responsabile', 'Nomina Responsabile Art. 28'],
        'istruzioni' => ['generateIstruzioniResponsabile', 'Istruzioni documentate al responsabile', 'Istruzioni al responsabile'],
        'questionario' => ['generateQuestionarioDueDiligence', 'Questionario di due diligence privacy fornitore', 'Questionario due diligence'],
        'autorizzazione' => ['generateAutorizzazioneSubResponsabili', 'Elenco sub-responsabili e autorizzazione', 'Autorizzazione sub-responsabili'],
    ];

    public function handle(DocumentGeneratorService $generator): int
    {
        $company = Company::where('vat_number', $this->option('company-vat'))->first();
        $principal = ClientController::where('company_id', $company?->id)->where('name', 'like', '%'.($this->option('mandante') ?: 'Enel').'%')->first();
        $outsourcer = ExternalProcessor::where('company_id', $company?->id)->where('name', 'like', '%'.($this->option('servizio') ?: 'Phoenix2People').'%')->first();

        if (! $company || ! $principal || ! $outsourcer) {
            $this->error('Società, mandante o società di servizio non trovati.');

            return self::FAILURE;
        }

        $apply = (bool) $this->option('apply');
        $legalRepresentative = $company->employees()->whereJsonContains('employee_roles', 'amministratore')->first()?->full_name ?? $company->property_name;
        $dpo = $this->option('dpo') ?: 'DPO designato dal Titolare (estremi di nomina e contatti da completare)';

        if ($apply) {
            $this->seedActivities($company, $principal, $outsourcer);
        }

        $activities = ProcessingActivity::with('clientController')->where('company_id', $company->id)->where('is_active', true)->orderBy('code')->get();
        $processors = ExternalProcessor::where('company_id', $company->id)->where('is_active', true)->orderBy('name')->get();
        $data = [
            'company' => $company, 'principal' => $principal, 'outsourcer' => $outsourcer, 'activities' => $activities,
            'processors' => $processors, 'legalRepresentative' => $legalRepresentative, 'dpo' => $dpo, 'date' => now(),
        ];
        $dir = storage_path('app/private/governance-'.Str::slug($company->name));

        foreach (self::DOCUMENTS as $view => [$typeName, $label, $file]) {
            $this->line($label);

            if (! $apply) {
                continue;
            }

            $pdf = Pdf::loadView("documents.governance.{$view}", $data)->setPaper('a4', 'portrait')->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
            $this->store($company, 'company', $company->id, $typeName, "{$label} — {$company->name}", "{$dir}/{$file}.pdf", $pdf->output());
        }

        foreach (self::SUPPLIER_DOCUMENTS as [$method, $typeName, $label]) {
            $this->line("{$label} — {$outsourcer->name}");

            if ($apply) {
                $path = "{$dir}/".Str::slug($outsourcer->name).'/'.Str::slug($label).'.pdf';
                $this->store($company, 'external_processor', $outsourcer->id, $typeName, "{$label} — {$outsourcer->name}", $path, $generator->{$method}($outsourcer)->output());
            }
        }

        $this->info($apply ? "Generati in {$dir}" : 'Simulazione: nessun file scritto.');

        return self::SUCCESS;
    }

    private function store(Company $company, string $morph, int|string $id, string $typeName, string $name, string $path, string $content): void
    {
        File::ensureDirectoryExists(dirname($path));
        file_put_contents($path, $content);

        $type = DocumentType::firstOrCreate(['name' => $typeName], ['doctype' => 'procedura', 'is_template' => false]);

        Document::updateOrCreate(
            ['company_id' => $company->id, 'documentable_type' => $morph, 'documentable_id' => $id, 'document_type_id' => $type->id, 'name' => $name],
            ['status' => 'draft', 'is_signed' => false, 'emitted_at' => now(), 'sync_status' => 'pending', 'source_app' => 'local', 'metadata' => ['local_path' => $path]]
        );
    }

    private function seedActivities(Company $company, ClientController $principal, ExternalProcessor $outsourcer): void
    {
        $service = $outsourcer->name;
        $rows = [
            ['TRAT-EN-01', "Promozione e raccolta proposte di contratto per conto di {$principal->name}", 'processor', $principal->id,
                "Attività di procacciamento d'affari: promozione delle offerte del Mandante, raccolta dei dati e delle proposte di contratto dei clienti e inoltro al Mandante, secondo le sue istruzioni.",
                'Misure precontrattuali su richiesta dell\'interessato (art. 6.1.b); consenso per i contatti promozionali, raccolto secondo l\'informativa del Mandante (art. 6.1.a).',
                'Clienti e potenziali clienti (privati e imprese). Dati anagrafici e di contatto, dati di fornitura e contrattuali, estremi di documenti di identità; nessun dato particolare.',
                "{$principal->name} (Titolare committente); {$service} (responsabile, operatività); fornitori di servizi informatici e di posta.",
                'Per la durata del mandato e secondo le istruzioni del Mandante; proposte non concluse non oltre 12 mesi, poi cancellazione o restituzione al Mandante.'],
            ['TIT-AMM-01', 'Amministrazione, contabilità e adempimenti fiscali', 'controller', null,
                'Contabilità, fatturazione, provvigioni, adempimenti fiscali e societari.',
                'Obbligo legale (art. 6.1.c); esecuzione del contratto (art. 6.1.b).',
                'Amministratore, soci, mandante, fornitori e consulenti, clienti destinatari di fatture. Dati anagrafici, fiscali e bancari.',
                "Consulente fiscale/commercialista; revisore legale; {$service}; Agenzia delle Entrate e altre autorità.",
                '10 anni (art. 2220 c.c.).'],
            ['TIT-FOR-01', 'Gestione dei fornitori e dei rapporti infragruppo', 'controller', null,
                "Gestione del rapporto con {$service} e con gli altri fornitori e consulenti: contratti, nomine art. 28, verifiche privacy.",
                'Esecuzione del contratto (art. 6.1.b); legittimo interesse (art. 6.1.f); obbligo legale (art. 28 GDPR).',
                'Referenti e rappresentanti dei fornitori. Dati anagrafici e di contatto, dati professionali.',
                "{$service}; consulenti; DPO.",
                'Durata del rapporto + 10 anni.'],
            ['TIT-SEC-01', 'Sicurezza informatica, posta elettronica e gestione delle violazioni', 'controller', null,
                'Protezione dei sistemi e della casella di posta privacy, log di accesso, gestione e notifica delle violazioni.',
                'Legittimo interesse alla sicurezza (art. 6.1.f); obbligo legale (artt. 33-34 GDPR).',
                'Utenti dei sistemi (Amministratore Unico, personale della società di servizio) e soggetti coinvolti da incidenti. Dati di accesso e log.',
                "{$service}; fornitori di servizi cloud e di posta; Garante privacy.",
                'Log 12 mesi; registro violazioni 5 anni.'],
            ['TIT-PRI-01', 'Richieste degli interessati, reclami e adempimenti privacy', 'controller', null,
                'Gestione delle richieste di esercizio dei diritti, dei reclami e dei rapporti con il DPO e l\'Autorità.',
                'Obbligo legale (artt. 12-22 GDPR); legittimo interesse alla difesa dei diritti (art. 6.1.f).',
                'Interessati richiedenti e reclamanti. Dati anagrafici e di contatto, contenuto della richiesta.',
                "DPO; {$service}; {$principal->name} (per i dati dei suoi clienti); Garante privacy.",
                '5 anni dalla chiusura della richiesta.'],
        ];

        foreach ($rows as [$code, $name, $role, $controller, $purposes, $basis, $subjects, $recipients, $retention]) {
            ProcessingActivity::updateOrCreate(
                ['company_id' => $company->id, 'code' => $code],
                ['name' => $name, 'role' => $role, 'client_controller_id' => $controller, 'purposes' => $purposes, 'legal_basis' => $basis,
                    'data_subject_categories' => $subjects, 'recipients' => $recipients, 'has_third_country_transfers' => false,
                    'retention_policy' => $retention, 'is_active' => true]
            );
        }
    }
}
