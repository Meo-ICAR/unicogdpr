<?php

namespace App\Services;

use App\Models\Company;
use App\Models\ComplaintRegistry;
use App\Models\DataBreach;
use App\Models\Dpia;
use App\Models\Employee;
use App\Models\ExternalProcessor;
use App\Support\NominaRoleProfiles;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfWrapper;
use Carbon\Carbon;
use Filament\Facades\Filament;
use Illuminate\Support\Str;
use InvalidArgumentException;

class DocumentGeneratorService
{
    /**
     * Restituisce l'azienda per cui generare il documento.
     *
     * Usa l'azienda passata dal chiamante (di norma $model->company); in
     * mancanza ripiega sul tenant Filament attivo. Non indovina più con
     * Company::first(): un fallback silenzioso poteva intestare il documento
     * all'azienda sbagliata.
     */
    protected function getCompany(?Company $company = null): Company
    {
        $company ??= Filament::getTenant() instanceof Company ? Filament::getTenant() : null;

        if (! $company instanceof Company) {
            throw new InvalidArgumentException(
                'Impossibile generare il documento: azienda di riferimento non determinabile.'
            );
        }

        return $company;
    }

    /**
     * Genera la Lettera di Designazione a Incaricato / Persona Autorizzata al Trattamento (Art. 29 GDPR)
     */
    public function generateNominaIncaricato(Employee $employee, array $options = []): DomPdfWrapper
    {
        // 'company' opzionale: consente di intestare la nomina a un'azienda
        // diversa dal datore di lavoro dell'operatore (es. il Titolare presso
        // cui presta la propria attività come collaboratore esterno, quando
        // il dipendente appartiene a un sub-fornitore come People Group).
        $company = $this->getCompany($options['company'] ?? $employee->company);
        $date = isset($options['date']) ? Carbon::parse($options['date']) : now();
        $customInstructions = $options['custom_instructions'] ?? null;

        $data = [
            'company' => $company,
            'employee' => $employee,
            'date' => $date,
            'customInstructions' => $customInstructions,
            'jobTitle' => $employee->job_title
                ?? (collect($employee->employee_roles)->filter()->map(fn (string $role): string => Str::ucfirst($role))->implode(', ')
                    ?: ($employee->employeeType?->name ?? 'Operatore / Collaboratore')),
            'department' => $employee->department ?? 'Operativo',
            'roleProfiles' => NominaRoleProfiles::for($employee->employee_roles),
        ];

        if (! filled($employee->job_title) && ! $this->isIstruttoria($employee, $options) && $this->isOamAgent($employee, $options)) {
            $data['jobTitle'] = 'Promozione commerciale / Agente OAM'
                .($employee->oam_at ? ', iscritto OAM dal '.$employee->oam_at->format('d/m/Y') : '')
                .(filled($employee->ivass_code) || $employee->ivass_at ? ', iscritto IVASS' : '');
        }

        $view = match (true) {
            $this->isIstruttoria($employee, $options) && $this->isOamAgent($employee, $options) => 'documents.nomina-incaricato-istruttoria-agente',
            $this->isIstruttoria($employee, $options) => 'documents.nomina-incaricato-istruttoria',
            default => 'documents.nomina-incaricato',
        };
        $data['legalRepresentative'] = $options['legal_representative'] ?? $this->legalRepresentativeName($company);

        return Pdf::loadView($view, $data)
            ->setPaper('a4', 'portrait')
            ->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
    }

    /**
     * Genera la Nomina a Responsabile del Trattamento (Art. 28 GDPR) di un
     * professionista o fornitore esterno di cui la società è Titolare.
     *
     * @param  array{date?: string, services_description?: string, roles?: list<string>, legal_representative?: string}  $options
     */
    public function generateNominaResponsabileEsterno(ExternalProcessor $processor, array $options = []): DomPdfWrapper
    {
        $company = $this->getCompany($processor->company);

        $data = [
            'company' => $company,
            'processor' => $processor,
            'date' => isset($options['date']) ? Carbon::parse($options['date']) : now(),
            'servicesDescription' => $options['services_description'] ?? $processor->processing_description,
            'roleProfiles' => NominaRoleProfiles::for($options['roles'] ?? []),
            'legalRepresentative' => $options['legal_representative'] ?? $this->legalRepresentativeName($company),
        ];

        if ($this->isSoftware($processor, $options)) {
            return $this->renderSupplierPdf('documents.software-nomina', $this->softwareData($processor, $options));
        }

        if ($this->isCallCenter($processor, $options)) {
            return $this->renderSupplierPdf('documents.call-center-nomina', $this->callCenterData($processor, $options));
        }

        if ($this->isOamCollaborator($processor, $options)) {
            return $this->renderSupplierPdf('documents.oam-collaboratore-nomina', $this->supplierData($processor, $options));
        }

        return Pdf::loadView('documents.nomina-responsabile-esterno', $data)
            ->setPaper('a4', 'portrait')
            ->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
    }

    /**
     * Dati comuni dei documenti per il fornitore (responsabile esterno).
     *
     * @param  array<string, mixed>  $options
     * @return array<string, mixed>
     */
    private function supplierData(ExternalProcessor $processor, array $options): array
    {
        $company = $this->getCompany($processor->company);

        return [
            'company' => $company,
            'processor' => $processor,
            'date' => isset($options['date']) ? Carbon::parse($options['date']) : now(),
            'legalRepresentative' => $options['legal_representative'] ?? $this->legalRepresentativeName($company),
            'specialClauses' => $options['special_clauses'] ?? [],
        ];
    }

    /**
     * Per i fornitori software (SaaS/cloud) valgono i documenti del pacchetto di qualifica A-D; `software` nelle opzioni forza la scelta.
     *
     * @param  array<string, mixed>  $options
     */
    private function isSoftware(ExternalProcessor $processor, array $options): bool
    {
        return (bool) ($options['software'] ?? $processor->isSoftwareProvider());
    }

    /**
     * Un fornitore è un call center (telemarketing, presa appuntamenti) se la descrizione del servizio lo dice; `call_center` nelle opzioni forza la scelta.
     *
     * @param  array<string, mixed>  $options
     */
    private function isCallCenter(ExternalProcessor $processor, array $options): bool
    {
        return (bool) ($options['call_center'] ?? preg_match('/call[ -]?center|telemarketing|teleselling/i', (string) $processor->processing_description));
    }

    /**
     * Un dipendente con ruolo di istruttore (o di back office) riceve la designazione per l'Area Back-Office; `istruttoria` nelle opzioni forza la scelta.
     *
     * @param  array<string, mixed>  $options
     */
    private function isIstruttoria(Employee $employee, array $options): bool
    {
        return (bool) ($options['istruttoria'] ?? collect($employee->employee_roles)->contains(fn (string $role): bool => in_array($role, ['istruttore', 'back office quinto e tfs', 'coordinatore back office'], true)));
    }

    /**
     * Un dipendente con codice o data di iscrizione OAM, o con ruolo commerciale, svolge anche attività di front-office commerciale: riceve il profilo misto; `oam_agent` nelle opzioni forza la scelta.
     *
     * @param  array<string, mixed>  $options
     */
    private function isOamAgent(Employee $employee, array $options): bool
    {
        return (bool) ($options['oam_agent'] ?? (filled($employee->oam_code) || $employee->oam_at !== null || in_array('commerciale', $employee->employee_roles ?? [], true)));
    }

    /**
     * Un fornitore è un collaboratore della rete OAM (agente in attività finanziaria) se la descrizione del servizio lo dice; `oam_collaborator` nelle opzioni forza la scelta.
     *
     * @param  array<string, mixed>  $options
     */
    private function isOamCollaborator(ExternalProcessor $processor, array $options): bool
    {
        return (bool) ($options['oam_collaborator'] ?? preg_match('/collaborator[ei]\s+(della\s+)?(rete\s+)?OAM|agent[ei]\s+(in\s+attivit[àa]\s+finanziaria|OAM)|rete\s+OAM/iu', (string) $processor->processing_description));
    }

    /**
     * Dati del pacchetto call center: riferimento del contratto.
     *
     * @param  array<string, mixed>  $options
     * @return array<string, mixed>
     */
    private function callCenterData(ExternalProcessor $processor, array $options): array
    {
        return $this->supplierData($processor, $options) + [
            'contractRef' => $processor->contract_date ? 'Contratto di Appalto del '.$processor->contract_date->format('d/m/Y') : 'Contratto di Appalto del ________________',
        ];
    }

    /**
     * Dati del pacchetto software: nome del software dalle applicazioni censite e riferimento del contratto.
     *
     * @param  array<string, mixed>  $options
     * @return array<string, mixed>
     */
    private function softwareData(ExternalProcessor $processor, array $options): array
    {
        $names = $processor->softwareApplications()->pluck('name')->filter()->unique()->values();

        return $this->supplierData($processor, $options) + [
            'softwareName' => $names->isNotEmpty() ? $names->implode(', ') : ($processor->processing_description ?: '________________'),
            'contractRef' => $processor->contract_date ? 'contratto del '.$processor->contract_date->format('d/m/Y') : '________________ (n. e data)',
        ];
    }

    /**
     * Nome del legale rappresentante (amministratore delegato in organigramma), se presente.
     */
    private function legalRepresentativeName(Company $company): ?string
    {
        if (filled($company->property_name)) {
            return $company->property_name;
        }

        return Employee::query()
            ->where('company_id', $company->id)
            ->whereJsonContains('employee_roles', 'amministratore delegato')
            ->first()
            ?->full_name;
    }

    /**
     * Questionario di due diligence privacy da far compilare al fornitore (art. 28 par. 1).
     *
     * @param  array<string, mixed>  $options
     */
    public function generateQuestionarioDueDiligence(ExternalProcessor $processor, array $options = []): DomPdfWrapper
    {
        if ($this->isSoftware($processor, $options)) {
            return $this->renderSupplierPdf('documents.software-questionario', $this->softwareData($processor, $options));
        }

        if ($this->isCallCenter($processor, $options)) {
            return $this->renderSupplierPdf('documents.call-center-questionario', $this->callCenterData($processor, $options));
        }

        if ($this->isOamCollaborator($processor, $options)) {
            return $this->renderSupplierPdf('documents.oam-collaboratore-questionario', $this->supplierData($processor, $options));
        }

        $sections = [
            'Organizzazione e governance' => [
                'Ragione sociale, sede legale e sedi di erogazione del servizio',
                'Nominativo e contatto del DPO o del referente privacy',
                'Il servizio ricade in una funzione essenziale o importante del Titolare? Descrivere la continuità garantita',
            ],
            'Misure di sicurezza' => [
                'Certificazioni possedute (ISO/IEC 27001, SOC 2, altre) e data di scadenza',
                'Cifratura dei dati in transito e a riposo',
                'Controllo degli accessi, autenticazione a più fattori e registrazione degli accessi',
                'Backup, disaster recovery e frequenza dei test di ripristino',
                'Ultimo penetration test o vulnerability assessment e data',
                'Formazione privacy e vincolo di riservatezza del personale',
            ],
            'Sub-responsabili e trasferimenti' => [
                'Elenco dei sub-responsabili con servizio e sede dei dati',
                'Dati trattati o accessibili da Paesi fuori dal SEE? Indicare Paese e garanzia (decisione di adeguatezza, DPF, SCC)',
                'Procedura di preavviso per nuovi sub-responsabili',
            ],
            'Violazioni e diritti degli interessati' => [
                'Procedura e contatto per la notifica di violazioni entro 24 ore',
                'Violazioni dei dati occorse negli ultimi 24 mesi che abbiano riguardato clienti',
                'Procedura per assistere il Titolare nelle richieste degli interessati',
            ],
            'Fine del rapporto' => [
                'Tempi e modalità di restituzione o cancellazione dei dati, backup compresi',
                'Formato di esportazione dei dati e assistenza alla migrazione',
                'Polizza assicurativa cyber e massimale',
            ],
        ];

        return $this->renderSupplierPdf('documents.questionario-due-diligence-fornitore', $this->supplierData($processor, $options) + ['sections' => $sections]);
    }

    /**
     * Lettera di autorizzazione ai sub-responsabili (art. 28 par. 2).
     *
     * @param  array{date?: string, legal_representative?: string, general?: bool, sub_processors?: list<array{name: string, service: string, location: string, guarantee?: string}>}  $options
     */
    public function generateAutorizzazioneSubResponsabili(ExternalProcessor $processor, array $options = []): DomPdfWrapper
    {
        if ($this->isSoftware($processor, $options)) {
            return $this->renderSupplierPdf('documents.software-subresponsabili', $this->softwareData($processor, $options) + [
                'subProcessors' => $options['sub_processors'] ?? [],
            ]);
        }

        $general = $options['general'] ?? (bool) $processor->general_authorization_granted;

        return $this->renderSupplierPdf('documents.autorizzazione-subresponsabili', $this->supplierData($processor, $options) + [
            'general' => $general,
            'subProcessors' => $options['sub_processors'] ?? [],
        ]);
    }

    /**
     * Istruzioni documentate al responsabile, allegato della nomina (art. 28 par. 3 lett. a).
     *
     * @param  array{date?: string, legal_representative?: string, subjects?: string, data_categories?: string}  $options
     */
    public function generateIstruzioniResponsabile(ExternalProcessor $processor, array $options = []): DomPdfWrapper
    {
        if ($this->isSoftware($processor, $options)) {
            return $this->renderSupplierPdf('documents.software-istruzioni', $this->softwareData($processor, $options));
        }

        if ($this->isCallCenter($processor, $options)) {
            return $this->renderSupplierPdf('documents.call-center-istruzioni', $this->callCenterData($processor, $options));
        }

        if ($this->isOamCollaborator($processor, $options)) {
            return $this->renderSupplierPdf('documents.oam-collaboratore-istruzioni', $this->supplierData($processor, $options));
        }

        return $this->renderSupplierPdf('documents.istruzioni-responsabile', $this->supplierData($processor, $options) + [
            'subjects' => $options['subjects'] ?? 'Clienti e prospect, collaboratori, dipendenti e fornitori del Titolare',
            'dataCategories' => $options['data_categories'] ?? 'Dati anagrafici e di contatto, dati contrattuali e finanziari, documenti di identità; nessun dato particolare salvo diversa indicazione',
        ]);
    }

    /**
     * Sommario dei documenti attesi dal fornitore secondo il task Fornitori-Privacy della suite.
     *
     * @param  array<string, mixed>  $options
     */
    public function generateChecklistFornitore(ExternalProcessor $processor, array $options = []): DomPdfWrapper
    {
        $checklist = app(SupplierChecklist::class);

        return $this->renderSupplierPdf('documents.checklist-fornitore', $this->supplierData($processor, $options) + [
            'rows' => $checklist->for($processor),
            'summary' => $checklist->summary($processor),
            'phases' => ['extra_see' => 'Se i dati escono dal SEE', 'esternalizzazione' => 'Servizi essenziali o importanti', 'formazione' => 'Formazione e-learning (OAM)', 'base' => 'Sempre'],
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function renderSupplierPdf(string $view, array $data): DomPdfWrapper
    {
        return Pdf::loadView($view, $data)
            ->setPaper('a4', 'portrait')
            ->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
    }

    /**
     * Genera la Nomina ad Amministratore di Sistema (Provvedimento Garante
     * 27/11/2008) per un addetto IT, anche esterno.
     *
     * @param  array{date?: string, legal_representative?: string, processor?: ExternalProcessor}  $options
     */
    public function generateNominaAmministratoreSistema(Employee $employee, array $options = []): DomPdfWrapper
    {
        $company = $this->getCompany($employee->company);

        $data = [
            'company' => $company,
            'employee' => $employee,
            'processor' => $options['processor'] ?? null,
            'date' => isset($options['date']) ? Carbon::parse($options['date']) : now(),
            'legalRepresentative' => $options['legal_representative'] ?? null,
        ];

        return Pdf::loadView('documents.nomina-amministratore-sistema', $data)
            ->setPaper('a4', 'portrait')
            ->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
    }

    /**
     * Genera l'Accordo di Riservatezza & Non Divulgazione (NDA) per dipendenti/collaboratori
     */
    public function generateAccordoRiservatezza(Employee $employee, array $options = []): DomPdfWrapper
    {
        $company = $this->getCompany($employee->company);
        $date = isset($options['date']) ? Carbon::parse($options['date']) : now();

        $data = [
            'company' => $company,
            'employee' => $employee,
            'date' => $date,
            'jobTitle' => $employee->job_title ?? 'Collaboratore',
        ];

        return Pdf::loadView('documents.accordo-riservatezza-nda', $data)
            ->setPaper('a4', 'portrait')
            ->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
    }

    /**
     * Genera l'Atto di Nomina a Sub-Responsabile del Trattamento (DPA Art. 28 GDPR)
     */
    public function generateDpaSubresponsabile(ExternalProcessor $processor, array $options = []): DomPdfWrapper
    {
        $company = $this->getCompany($processor->company);
        $date = isset($options['date']) ? Carbon::parse($options['date']) : ($processor->dpa_signed_at ?? now());
        $expiresAt = isset($options['expires_at']) ? Carbon::parse($options['expires_at']) : ($processor->dpa_expires_at ?? now()->addYear());

        $data = [
            'company' => $company,
            'processor' => $processor,
            'date' => $date,
            'expiresAt' => $expiresAt,
            'servicesDescription' => $options['services_description'] ?? 'Fornitura di servizi informatici / cloud / brokeraggio liste / outsourcing operativo',
        ];

        return Pdf::loadView('documents.dpa-subresponsabile', $data)
            ->setPaper('a4', 'portrait')
            ->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
    }

    /**
     * Genera il Modello / Dossier di Notifica Data Breach (Art. 33/34 GDPR)
     */
    public function generateNotificaDataBreach(DataBreach $breach, array $options = []): DomPdfWrapper
    {
        $company = $this->getCompany($breach->company ?? null);
        $date = isset($options['date']) ? Carbon::parse($options['date']) : now();

        $data = [
            'company' => $company,
            'breach' => $breach,
            'date' => $date,
        ];

        return Pdf::loadView('documents.notifica-data-breach', $data)
            ->setPaper('a4', 'portrait')
            ->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
    }

    /**
     * Genera il Modulo di Segnalazione Incident/Data Breach (intake compilato dal
     * segnalante/responsabile IT), distinto dal Dossier di Notifica Art. 33/34
     * generato da generateNotificaDataBreach() per la comunicazione al Garante.
     */
    public function generateSegnalazioneDataBreach(DataBreach $breach, array $options = []): DomPdfWrapper
    {
        $company = $this->getCompany($breach->company ?? null);
        $date = isset($options['date']) ? Carbon::parse($options['date']) : now();

        $data = [
            'company' => $company,
            'breach' => $breach,
            'date' => $date,
        ];

        return Pdf::loadView('documents.segnalazione-data-breach', $data)
            ->setPaper('a4', 'portrait')
            ->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
    }

    /**
     * Genera il report della Valutazione d'Impatto sulla Protezione dei Dati (DPIA - Art. 35 GDPR)
     */
    public function generateDpiaReport(Dpia $dpia, array $options = []): DomPdfWrapper
    {
        $company = $this->getCompany($dpia->company);
        $date = isset($options['date']) ? Carbon::parse($options['date']) : now();

        $data = [
            'company' => $company,
            'dpia' => $dpia->load(['items.riskCatalog', 'items.impactCatalog', 'processingActivity', 'dpoSignedBy']),
            'date' => $date,
        ];

        return Pdf::loadView('documents.dpia-report', $data)
            ->setPaper('a4', 'portrait')
            ->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
    }

    /**
     * Genera la Scheda Pratica Transazionale di un fascicolo reclami: aggrega
     * tutti gli eventi di complaint_registry che condividono lo stesso
     * protocol_number (un fascicolo = più righe/eventi in cronologia) in
     * un'unica scheda con intestazione di sintesi e registro cronologico
     * completo.
     */
    public function generateSchedaReclamo(string $protocolNumber, array $options = []): DomPdfWrapper
    {
        $events = ComplaintRegistry::where('protocol_number', $protocolNumber)
            ->orderBy('event_sequence')
            ->get();

        if ($events->isEmpty()) {
            throw new InvalidArgumentException("Nessun evento trovato per il protocollo {$protocolNumber}.");
        }

        $first = $events->first();
        $last = $events->last();
        $company = $this->getCompany($first->company);
        $date = isset($options['date']) ? Carbon::parse($options['date']) : now();

        $titolareResponsabile = collect([
            $first->master_agency ? "{$first->master_agency} (Resp. Trattamento)" : null,
            $first->mandating_company ? "{$first->mandating_company} (Titolare)" : null,
        ])->filter()->implode(' / ');

        // Sintesi automatica ricavata dagli eventi (non campi dedicati a livello di
        // fascicolo): elenco dei sub-fornitori distinti citati in cronologia e,
        // come esito finale, azione/blacklist/log freeze dell'ultimo evento.
        $vendorTerzi = $events->pluck('sub_supplier')->filter()->unique()->implode(' | ');
        $esitoFinale = collect([$last->operational_action, $last->dnc_blacklist_status, $last->log_freeze_retention])
            ->filter()
            ->implode(' | ');

        $data = [
            'company' => $company,
            'protocolNumber' => $protocolNumber,
            'events' => $events,
            'last' => $last,
            'date' => $date,
            'complainantName' => $first->complainant_name,
            'complainantFiscalCode' => $first->complainant_fiscal_code,
            'complainantContact' => collect([$first->complainant_phone ? "Tel: {$first->complainant_phone}" : null, $first->complainant_email ? "PEC: {$first->complainant_email}" : null])->filter()->implode(' / '),
            'titolareResponsabile' => $titolareResponsabile,
            'vendorTerzi' => $vendorTerzi,
            'oggetto' => $first->description,
            'esitoFinale' => $esitoFinale,
        ];

        return Pdf::loadView('documents.scheda-reclamo', $data)
            ->setPaper('a4', 'portrait')
            ->setOption(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
    }
}
