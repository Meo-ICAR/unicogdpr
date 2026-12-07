<?php

namespace App\Services\SuiteImport;

use App\Models\ClientController;
use App\Models\Company;
use App\Models\Suite\SuiteBanca;
use App\Models\Suite\SuiteCompany;
use App\Services\SuiteImport\Concerns\ImportsBySourceKey;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ClientControllerImporter
{
    use ImportsBySourceKey;

    public const SOURCE_SYSTEM = 'unicosuite:clientis';

    /** Stati della banca che la rendono non attiva. */
    private const INACTIVE_STATUSES = ['SCADUTO', 'RECEDUTO'];

    /**
     * Importa le banche della suite come titolari/contitolari della societa' indicata.
     *
     * I campi privacy compilati in locale non vengono toccati; chi non e' piu' nella suite viene disattivato.
     */
    public function import(Company $local, SuiteCompany $suite): ImportReport
    {
        $rows = SuiteBanca::query()
            ->where('company_id', $suite->id)
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get()
            ->map(fn (SuiteBanca $row): array => [
                'id' => $row->id,
                'name' => $row->name,
                'key' => $this->firstFilled($row->piva),
                'email' => $row->email,
                'dpo_contact' => $this->firstFilled($row->dpo_email, $row->privacy_contact_email),
                'agreement_date' => $row->stipulated_at,
                'is_active' => (bool) $row->is_active && ! in_array(strtoupper(trim((string) $row->status)), self::INACTIVE_STATUSES, true),
                'is_dummy' => (bool) $row->is_dummy,
            ])
            ->all();

        return $this->importRows($local, $rows);
    }

    /**
     * Importa i mandatari restituiti dall'API di unicooam (GET /api/mandatari).
     *
     * @param  list<array<string, mixed>>  $mandatari
     */
    public function importFromApi(Company $local, array $mandatari): ImportReport
    {
        if ($mandatari === []) {
            throw new RuntimeException("L'API non ha restituito mandatari: importazione annullata, nessuno viene disattivato.");
        }

        $rows = array_map(fn (array $row): array => [
            'id' => $row['id'] ?? null,
            'name' => $row['denominazione'] ?? null,
            'key' => $this->firstFilled($row['partita_iva'] ?? null),
            'email' => $row['email'] ?? null,
            'dpo_contact' => $this->firstFilled($row['email_dpo'] ?? null, $row['email_privacy'] ?? null),
            'agreement_date' => $row['data_convenzione'] ?? null,
            'is_active' => (bool) ($row['attivo'] ?? false) && ! in_array(strtoupper(trim((string) ($row['stato'] ?? ''))), self::INACTIVE_STATUSES, true),
            'is_dummy' => (bool) ($row['fittizio'] ?? false),
        ], $mandatari);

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
                if ($row['is_dummy']) {
                    $report->skipped("banca {$row['id']} fittizia");

                    continue;
                }

                $name = $this->firstFilled($row['name']);

                if ($name === null) {
                    $report->skipped("banca {$row['id']} senza nome");

                    continue;
                }

                $key = $row['key'];

                if ($key === null) {
                    $report->skipped("banca {$row['id']} senza partita IVA");

                    continue;
                }

                if (isset($seenKeys[mb_strtolower($key)])) {
                    $report->skipped("banca {$row['id']} con partita IVA già importata");

                    continue;
                }

                $result = $this->upsertBySourceKey(
                    ClientController::class,
                    self::SOURCE_SYSTEM,
                    (string) $row['id'],
                    [
                        'company_id' => $local->id,
                        'name' => $name,
                        'vat_number' => $key,
                        'email' => $this->firstFilled($row['email']),
                        'dpo_contact' => $row['dpo_contact'],
                        'agreement_date' => $this->dateOrNull($row['agreement_date']),
                        'is_active' => $row['is_active'],
                    ],
                    ['dpo_contact'],
                    $claimedIds,
                );

                if ($result === null) {
                    $report->skipped("banca {$row['id']} eliminata in locale");

                    continue;
                }

                $seenKeys[mb_strtolower($key)] = true;
                $this->countStatus($report, $result['status']);
            }

            $this->deactivateMissingBySource(ClientController::class, self::SOURCE_SYSTEM, $local, array_keys($claimedIds), $report);
        });

        return $report;
    }
}
