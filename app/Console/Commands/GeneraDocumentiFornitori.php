<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\ExternalProcessor;
use App\Services\DocumentGeneratorService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class GeneraDocumentiFornitori extends Command
{
    /**
     * @var string
     */
    protected $signature = 'fornitori:genera-documenti
        {--company-vat=10282211001 : Partita IVA della società titolare}
        {--apply : Scrive i PDF e i Document (senza questa opzione è una simulazione)}';

    /**
     * @var string
     */
    protected $description = 'Genera nomina art. 28, istruzioni, questionario e autorizzazione sub-responsabili per i fornitori senza nomina né DPA nel contratto';

    /** @var array<string, array{0: string, 1: string, 2: string}> chiave => [metodo, nome tipo documento, etichetta] */
    private const DOCUMENTS = [
        'nomina' => ['generateNominaResponsabileEsterno', 'Nomina Responsabile', 'Nomina Responsabile Art. 28'],
        'istruzioni' => ['generateIstruzioniResponsabile', 'Istruzioni documentate al responsabile', 'Istruzioni al responsabile'],
        'questionario' => ['generateQuestionarioDueDiligence', 'Questionario di due diligence privacy fornitore', 'Questionario due diligence'],
        'autorizzazione' => ['generateAutorizzazioneSubResponsabili', 'Elenco sub-responsabili e autorizzazione', 'Autorizzazione sub-responsabili'],
    ];

    public function handle(DocumentGeneratorService $generator): int
    {
        $company = Company::where('vat_number', $this->option('company-vat'))->first();

        if (! $company) {
            $this->error('Società non trovata.');

            return self::FAILURE;
        }

        $apply = (bool) $this->option('apply');
        $typeIds = DocumentType::query()->whereIn('name', array_column(self::DOCUMENTS, 1))->pluck('id', 'name');
        $dir = storage_path('app/private/fornitori-'.Str::slug($company->name));
        $count = 0;

        $processors = ExternalProcessor::where('company_id', $company->id)
            ->where('is_active', true)
            ->where('has_dpa_signed', false)
            ->whereDoesntHave('documents', fn ($query) => $query->where('document_type_id', $typeIds[self::DOCUMENTS['nomina'][1]] ?? 0))
            ->orderBy('name')
            ->get();

        foreach ($processors as $processor) {
            $this->line($processor->name);

            foreach (self::DOCUMENTS as [$method, $typeName, $label]) {
                $typeId = $typeIds[$typeName] ?? null;

                if ($typeId === null) {
                    $this->warn("  tipo documento mancante: {$typeName}");

                    continue;
                }

                $name = "{$label} — {$processor->name}";
                $this->line("  {$name}");
                $count++;

                if (! $apply) {
                    continue;
                }

                $path = "{$dir}/".Str::slug($processor->name).'/'.Str::slug($label).'.pdf';
                File::ensureDirectoryExists(dirname($path));
                file_put_contents($path, $generator->{$method}($processor)->output());

                Document::updateOrCreate(
                    [
                        'company_id' => $company->id,
                        'documentable_type' => 'external_processor',
                        'documentable_id' => $processor->id,
                        'document_type_id' => $typeId,
                        'name' => $name,
                    ],
                    [
                        'status' => 'draft',
                        'is_signed' => false,
                        'emitted_at' => now(),
                        'sync_status' => 'pending',
                        'source_app' => 'local',
                        'metadata' => ['local_path' => $path],
                    ]
                );
            }
        }

        $this->info(($apply ? 'Generati' : 'Da generare').": {$count} documenti per {$processors->count()} fornitori".($apply ? " in {$dir}" : ''));

        return self::SUCCESS;
    }
}
