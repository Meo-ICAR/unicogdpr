<?php

namespace App\Services;

use App\Models\ExternalProcessor;
use App\Models\Suite\SuiteDocumentRequirement;
use App\Models\Suite\SuiteTask;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Checklist documentale per fornitore: i tipi documento richiesti sono quelli
 * del task `Fornitori-Privacy` della suite (taskable `external_processor`);
 * qui si verifica quali sono agli atti tra i documenti del fornitore.
 */
class SupplierChecklist
{
    public const TASK_NAME = 'Fornitori-Privacy';

    private const CONTRACT_TYPE = 'Contratto fornitore';

    private const NOMINATION_TYPE = 'Nomina Responsabile';

    private const SUB_PROCESSORS_TYPE = 'Elenco sub-responsabili e autorizzazione';

    /** Tipi documento locali che valgono come contratto (appalto/servizi). */
    private const CONTRACT_ALIASES = ['Contratto di Appalto/Servizi'];

    /** @var Collection<int, array{name: string, required: bool, phase: ?string}>|null */
    private ?Collection $requirements = null;

    /**
     * @return Collection<int, array{name: string, required: bool, phase: ?string}>
     */
    public function requirements(): Collection
    {
        return $this->requirements ??= $this->loadRequirements();
    }

    /**
     * @return list<array{name: string, required: bool, phase: ?string, present: bool}>
     */
    public function for(ExternalProcessor $processor): array
    {
        $filedNames = $processor->documents()
            ->where(fn ($query) => $query->whereNull('documents.status')->orWhereNotIn('documents.status', ['pending', 'draft', 'sent']))
            ->join('document_types', 'document_types.id', '=', 'documents.document_type_id')
            ->pluck('document_types.name')
            ->map(fn (string $name): string => mb_strtolower($name))
            ->all();

        return $this->requirements()
            ->map(fn (array $requirement): array => $this->withApplicability($requirement, $processor))
            ->map(fn (array $requirement): array => $requirement + ['present' => $this->isPresent($requirement['name'], $filedNames, $processor)])
            ->values()
            ->all();
    }

    /**
     * I documenti delle fasi condizionali diventano obbligatori solo per i fornitori che trasferiscono dati
     * fuori dal SEE (`extra_see`) o erogano un servizio essenziale o importante (`esternalizzazione`).
     *
     * @param  array{name: string, required: bool, phase: ?string}  $requirement
     * @return array{name: string, required: bool, phase: ?string}
     */
    private function withApplicability(array $requirement, ExternalProcessor $processor): array
    {
        $applies = match ($requirement['phase']) {
            'extra_see' => (bool) $processor->transfers_outside_eea,
            'esternalizzazione' => (bool) $processor->is_critical_service,
            'formazione' => (bool) $processor->is_training_provider,
            default => false,
        };

        return $applies ? ['required' => true] + $requirement : $requirement;
    }

    /**
     * @return array{filed: int, total: int}
     */
    public function summary(ExternalProcessor $processor): array
    {
        $required = array_filter($this->for($processor), fn (array $row): bool => $row['required']);

        return [
            'filed' => count(array_filter($required, fn (array $row): bool => $row['present'])),
            'total' => count($required),
        ];
    }

    /**
     * @param  list<string>  $filedNames
     */
    private function isPresent(string $name, array $filedNames, ExternalProcessor $processor): bool
    {
        $names = match ($name) {
            self::CONTRACT_TYPE => [self::CONTRACT_TYPE, ...self::CONTRACT_ALIASES],
            default => [$name],
        };

        if (array_intersect(array_map('mb_strtolower', $names), $filedNames) !== []) {
            return true;
        }

        return match ($name) {
            self::NOMINATION_TYPE => (bool) $processor->has_dpa_signed,
            self::SUB_PROCESSORS_TYPE => filled($processor->sub_processors_list_url),
            default => false,
        };
    }

    /**
     * @return Collection<int, array{name: string, required: bool, phase: ?string}>
     */
    private function loadRequirements(): Collection
    {
        try {
            return $this->queryRequirements();
        } catch (QueryException $exception) {
            Log::warning('Checklist fornitori: database della suite non raggiungibile ('.$exception::class.').');

            return collect();
        }
    }

    /**
     * @return Collection<int, array{name: string, required: bool, phase: ?string}>
     */
    private function queryRequirements(): Collection
    {
        $taskId = SuiteTask::query()
            ->where('name', self::TASK_NAME)
            ->where('taskable', 'external_processor')
            ->where('is_active', 1)
            ->value('id');

        if ($taskId === null) {
            return collect();
        }

        $requirements = SuiteDocumentRequirement::query()
            ->where('task_id', $taskId)
            ->orderBy('sort_order')
            ->get(['document_type_id', 'is_required', 'phase']);

        $names = DB::connection('unicosuite')->table('document_types')
            ->whereIn('id', $requirements->pluck('document_type_id'))
            ->pluck('name', 'id');

        return $requirements
            ->map(fn (SuiteDocumentRequirement $row): array => [
                'name' => (string) ($names[$row->document_type_id] ?? ''),
                'required' => (bool) $row->is_required,
                'phase' => $row->phase,
            ])
            ->filter(fn (array $row): bool => $row['name'] !== '')
            ->values();
    }
}
