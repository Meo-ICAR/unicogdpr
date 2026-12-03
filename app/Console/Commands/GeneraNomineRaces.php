<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Document;
use App\Models\Employee;
use App\Models\ExternalProcessor;
use App\Services\DocumentGeneratorService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GeneraNomineRaces extends Command
{
    /**
     * @var string
     */
    protected $signature = 'nomine:races
        {--apply : Scrive i PDF e i Document (senza questa opzione è una simulazione)}';

    /**
     * @var string
     */
    protected $description = 'Genera le nomine personalizzate per ruolo delle persone in organigramma di RACES FINANCE (bozze PDF e Document)';

    private const COMPANY_VAT = '10282211001';

    /** Cartella NOMINE di Races su Google Drive. */
    private const DRIVE_NOMINE_FOLDER = '1rSqUZVyzdTPipOz95uY4oEHa_Oqydanx';

    /** @var list<string> Autorizzati (art. 29): cognomi come in organigramma. */
    private const INCARICATI = [
        'Bastione', 'Fummo', 'Malpeli', 'Zaccaria', 'Voce Salvatore', 'Avallone', 'Giordano', 'Gravina',
        'Mancini', 'Senese', 'Bracale', 'Gargiulo', 'Perna', 'Quarto', 'Zappia',
    ];

    /** @var list<string> Dipendenti di Ancora (Greco, IT di Ancora, riceve la nomina ad AdS), autorizzati su istruzione del Titolare. */
    private const PERSONALE_ANCORA = ['Perna', 'Quarto', 'Zappia'];

    /**
     * Responsabili esterni (art. 28): partita IVA o nome del fornitore => cognomi delle persone di riferimento.
     *
     * @var array<string, list<string>>
     */
    private const RESPONSABILI = [
        '02875020642' => ['Ferri'],
        '08624381219' => ['Muscetti'],
        '05319361217' => ['Iozzi'],
        '06140620722' => ['Allegretti'],
        '13933591003' => [...self::PERSONALE_ANCORA, 'Greco'],
        'AVV. FRANCESCO MAIELLO' => ['Maiello'],
    ];

    /** @var list<string> Amministratori di sistema. */
    private const AMMINISTRATORI = ['Greco', 'Iozzi'];

    public function handle(DocumentGeneratorService $generator): int
    {
        $company = Company::where('vat_number', self::COMPANY_VAT)->first();

        if (! $company) {
            $this->error('Società RACES FINANCE non trovata.');

            return self::FAILURE;
        }

        $apply = (bool) $this->option('apply');
        $employees = Employee::where('company_id', $company->id)->get()->keyBy('last_name');
        $legalRepresentative = $employees->get('Bracale')?->full_name;
        $dir = storage_path('app/private/nomine-races');
        $count = 0;

        foreach (self::INCARICATI as $lastName) {
            $employee = $employees->get($lastName);

            if (! $employee) {
                $this->warn("Persona non trovata: {$lastName}");

                continue;
            }

            $instructions = in_array($lastName, self::PERSONALE_ANCORA, true)
                ? 'La designazione è rilasciata dal Titolare in relazione all\'attività svolta in qualità di personale di Ancora S.r.l., nominata responsabile del trattamento: le istruzioni qui riportate si aggiungono a quelle di Ancora.'
                : null;

            $pdf = $generator->generateNominaIncaricato($employee, ['company' => $company, 'custom_instructions' => $instructions]);
            $count += $this->store($apply, $pdf->output(), "{$dir}/incaricati", 'Nomina Incaricato', 20, 'employee', $employee->id, $employee->full_name, $company);
        }

        foreach (self::RESPONSABILI as $key => $lastNames) {
            $processor = ExternalProcessor::where('company_id', $company->id)
                ->where(fn ($q) => $q->where('vat_number', $key)->orWhere('name', $key))
                ->first();

            if (! $processor) {
                $this->warn("Responsabile esterno non trovato: {$key}");

                continue;
            }

            $roles = collect($lastNames)
                ->flatMap(fn (string $name): array => $employees->get($name)?->employee_roles ?? [])
                ->unique()
                ->values()
                ->all();

            $pdf = $generator->generateNominaResponsabileEsterno($processor, ['roles' => $roles, 'legal_representative' => $legalRepresentative]);
            $count += $this->store($apply, $pdf->output(), "{$dir}/responsabili", 'Nomina Responsabile Art. 28', 21, 'external_processor', $processor->id, $processor->name, $company);
        }

        foreach (self::AMMINISTRATORI as $lastName) {
            $employee = $employees->get($lastName);
            $processor = $employee ? $this->processorOf($employee, $company) : null;

            if (! $employee) {
                $this->warn("Persona non trovata: {$lastName}");

                continue;
            }

            $pdf = $generator->generateNominaAmministratoreSistema($employee, ['processor' => $processor, 'legal_representative' => $legalRepresentative]);
            $count += $this->store($apply, $pdf->output(), "{$dir}/amministratori-sistema", 'Nomina Amministratore di Sistema', 22, 'employee', $employee->id, $employee->full_name, $company);
        }

        $this->info(($apply ? 'Generate' : 'Da generare').": {$count} nomine".($apply ? " in {$dir}" : ''));

        return self::SUCCESS;
    }

    private function processorOf(Employee $employee, Company $company): ?ExternalProcessor
    {
        $vat = collect(self::RESPONSABILI)->search(fn (array $names): bool => in_array($employee->last_name, $names, true));

        return $vat === false ? null : ExternalProcessor::where('company_id', $company->id)->where('vat_number', $vat)->first();
    }

    private function store(bool $apply, string $pdf, string $dir, string $label, int $documentTypeId, string $documentableType, int|string $documentableId, string $subject, Company $company): int
    {
        $name = "{$label} — {$subject}";
        $this->line("  {$name}");

        if (! $apply) {
            return 1;
        }

        File::ensureDirectoryExists($dir);
        $path = $dir.'/'.Str::slug($name).'.pdf';
        file_put_contents($path, $pdf);

        Document::updateOrCreate(
            [
                'company_id' => $company->id,
                'documentable_type' => $documentableType,
                'documentable_id' => $documentableId,
                'document_type_id' => $documentTypeId,
                'name' => $name,
            ],
            [
                'status' => 'draft',
                'is_signed' => false,
                'emitted_at' => now(),
                'sync_status' => 'pending',
                'source_app' => 'local',
                'app_drive_id' => self::DRIVE_NOMINE_FOLDER,
                'metadata' => ['local_path' => $path],
            ]
        );

        return 1;
    }
}
