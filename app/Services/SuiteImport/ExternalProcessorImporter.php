<?php

namespace App\Services\SuiteImport;

use App\Models\Company;
use App\Models\ExternalProcessor;
use App\Models\Suite\SuiteCompany;
use App\Models\Suite\SuiteFornitore;
use App\Services\SuiteImport\Concerns\ImportsBySourceKey;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ExternalProcessorImporter
{
    use ImportsBySourceKey;

    public const SOURCE_SYSTEM = 'unicosuite:fornitoris';

    public const AGENT_DESCRIPTION = 'Collaboratore della rete OAM (agente in attività finanziaria): promozione e collocamento di finanziamenti e prodotti assicurativi connessi per conto della società, con raccolta e gestione dei dati e dei documenti dei clienti.';

    /**
     * Importa gli agenti attivi della suite (esclusi i dipendenti, già nell'organigramma) come responsabili esterni della societa' indicata.
     *
     * I campi privacy compilati in locale non vengono toccati; chi non e' piu' nella suite viene disattivato.
     */
    public function import(Company $local, SuiteCompany $suite): ImportReport
    {
        $rows = SuiteFornitore::query()
            ->where('company_id', $suite->id)
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get()
            ->map(fn (SuiteFornitore $row): array => [
                'id' => $row->id,
                'name' => $row->name,
                'key' => $this->firstFilled($row->piva, $row->cf),
                'email' => $row->email,
                'pec' => $row->pec,
                'phone' => $row->tel,
                'address' => $this->composeAddress($row->indirizzo, $row->cap, $row->comune, $row->prov),
                'contract_date' => $row->stipulated_at,
                'is_active' => (bool) $row->is_active,
                'is_employee' => (bool) $row->isdipendente,
            ])
            ->all();

        return $this->importRows($local, $rows);
    }

    /**
     * Importa gli agenti restituiti dall'API di unicooam (GET /api/agenti).
     *
     * @param  list<array<string, mixed>>  $agenti
     */
    public function importFromApi(Company $local, array $agenti): ImportReport
    {
        if ($agenti === []) {
            throw new RuntimeException("L'API non ha restituito agenti: importazione annullata, nessuno viene disattivato.");
        }

        $rows = array_map(fn (array $row): array => [
            'id' => $row['id'] ?? null,
            'name' => $row['nominativo'] ?? null,
            'key' => $this->firstFilled($row['partita_iva'] ?? null, $row['codice_fiscale'] ?? null),
            'email' => $row['email'] ?? null,
            'pec' => $row['pec'] ?? null,
            'phone' => $row['telefono'] ?? null,
            'address' => $this->composeAddress($row['indirizzo'] ?? null, $row['cap'] ?? null, $row['comune'] ?? null, $row['provincia'] ?? null),
            'contract_date' => $row['data_contratto'] ?? null,
            'is_active' => (bool) ($row['attivo'] ?? false),
            'is_employee' => (bool) ($row['dipendente'] ?? false),
        ], $agenti);

        return $this->importRows($local, $rows);
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    private function importRows(Company $local, array $rows): ImportReport
    {
        $report = new ImportReport;

        DB::transaction(function () use ($local, $rows, $report): void {
            /** @var array<int, true> $claimedIds */
            $claimedIds = [];

            /** @var array<string, true> $seenKeys */
            $seenKeys = [];

            foreach ($rows as $row) {
                if ($row['is_employee'] || ! $row['is_active']) {
                    continue;
                }

                $name = $this->firstFilled($row['name']);

                if ($name === null) {
                    $report->skipped("fornitore {$row['id']} senza nome");

                    continue;
                }

                $key = $row['key'];

                if ($key === null) {
                    $report->skipped("fornitore {$row['id']} senza partita IVA né codice fiscale");

                    continue;
                }

                if (isset($seenKeys[mb_strtolower($key)])) {
                    $report->skipped("fornitore {$row['id']} con partita IVA o codice fiscale già importato");

                    continue;
                }

                $result = $this->upsertBySourceKey(
                    ExternalProcessor::class,
                    self::SOURCE_SYSTEM,
                    (string) $row['id'],
                    [
                        'company_id' => $local->id,
                        'name' => $name,
                        'vat_number' => $key,
                        'email' => $this->firstFilled($row['email']),
                        'pec' => $this->firstFilled($row['pec']),
                        'phone' => $this->firstFilled($row['phone']),
                        'address' => $row['address'],
                        'contract_date' => $this->dateOrNull($row['contract_date']),
                        'is_active' => true,
                        'processing_description' => self::AGENT_DESCRIPTION,
                    ],
                    ['processing_description'],
                    $claimedIds,
                );

                if ($result === null) {
                    $report->skipped("fornitore {$row['id']} eliminato in locale");

                    continue;
                }

                $seenKeys[mb_strtolower($key)] = true;
                $this->countStatus($report, $result['status']);
            }

            $this->deactivateMissingBySource(ExternalProcessor::class, self::SOURCE_SYSTEM, $local, array_keys($claimedIds), $report);
        });

        return $report;
    }

    private function composeAddress(mixed ...$parts): ?string
    {
        $filled = array_filter(array_map(fn (mixed $part): string => trim((string) $part), $parts), fn (string $part): bool => $part !== '');

        return $filled === [] ? null : implode(' ', $filled);
    }
}
