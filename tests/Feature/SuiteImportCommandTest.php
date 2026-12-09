<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\ClientController;
use App\Models\Company;
use App\Models\Employee;
use App\Models\EmployeeType;
use App\Models\ExternalProcessor;
use App\Models\Resource;
use App\Models\Suite\SuiteCompany;
use App\Models\User;
use App\Services\SuiteImport\ClientControllerImporter;
use App\Services\SuiteImport\EmployeeImporter;
use App\Services\SuiteImport\ExternalProcessorImporter;
use App\Services\SuiteImport\ImportReport;
use App\Services\SuiteImport\RoleImporter;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Tests\Support\SuiteFixtures;
use Tests\TestCase;

class SuiteImportCommandTest extends TestCase
{
    use RefreshDatabase;
    use SuiteFixtures;

    private int $suiteCompanyId;

    protected function setUp(): void
    {
        parent::setUp();

        // Il .env punta all'API reale dell'organigramma: i test leggono dal database della suite.
        config(['suite_import.organigramma_api.url' => null]);

        $this->suiteTruncate();

        $this->suiteCompanyId = $this->suiteInsert('companies', ['name' => 'Races Finance S.r.l.', 'piva' => '10282211001', 'vat_number' => '05822361007']);
        Company::factory()->create(['vat_number' => '10282211001']);
        config(['suite_import.company_vat_numbers' => ['10282211001']]);
    }

    private function seedFullSuite(): void
    {
        $this->suiteInsert('employees', ['company_id' => $this->suiteCompanyId, 'first_name' => 'Mario', 'last_name' => 'Rossi', 'is_active' => 1]);
        $this->suiteInsert('fornitoris', ['company_id' => $this->suiteCompanyId, 'name' => 'Agenzia Alfa', 'piva' => '01234567890', 'is_active' => 1]);
        $this->suiteInsert('clientis', ['company_id' => $this->suiteCompanyId, 'name' => 'Banca Beta', 'piva' => '09876543210', 'is_active' => 1]);
        $this->suiteInsert('employee_types', ['name' => 'ruolo suite nuovo']);
    }

    public function test_agents_and_mandators_are_read_from_the_unicooam_api_when_configured(): void
    {
        config(['suite_import.organigramma_api.url' => 'https://oam.test/api/organigramma', 'suite_import.organigramma_api.key' => 'k']);

        Http::fake([
            'oam.test/api/agenti*' => Http::response(['agenti' => [
                ['id' => 1, 'nominativo' => 'Rossi Mario', 'partita_iva' => '12345678903', 'codice_fiscale' => null, 'email' => 'm@example.test', 'pec' => null, 'telefono' => null, 'indirizzo' => 'Via Roma 1', 'cap' => '00100', 'comune' => 'Roma', 'provincia' => 'RM', 'data_contratto' => null, 'attivo' => true, 'dipendente' => false],
                ['id' => 2, 'nominativo' => 'Ex Agente', 'partita_iva' => '22222222222', 'attivo' => false, 'dipendente' => false],
                ['id' => 3, 'nominativo' => 'Agente Dipendente', 'partita_iva' => '33333333333', 'attivo' => true, 'dipendente' => true],
            ]]),
            'oam.test/api/mandatari*' => Http::response(['mandatari' => [
                ['id' => 7, 'denominazione' => 'Banca Beta', 'partita_iva' => '09876543210', 'email_dpo' => 'dpo@beta.test', 'attivo' => true, 'stato' => 'ATTIVO', 'fittizio' => false],
                ['id' => 8, 'denominazione' => 'Banca Scaduta', 'partita_iva' => '11111111111', 'attivo' => true, 'stato' => 'SCADUTO', 'fittizio' => false],
            ]]),
        ]);

        $this->artisan('suite:import', ['--only' => ['agenti', 'banche']])->assertExitCode(0);

        $this->assertSame(['Rossi Mario'], ExternalProcessor::query()->where('is_active', true)->pluck('name')->all());
        $this->assertSame('Via Roma 1 00100 Roma RM', ExternalProcessor::query()->value('address'));
        $this->assertSame(['Banca Beta'], ClientController::query()->where('is_active', true)->pluck('name')->all());
        $this->assertSame('dpo@beta.test', ClientController::query()->where('name', 'Banca Beta')->value('dpo_contact'));
    }

    public function test_organigramma_api_imports_oam_registration(): void
    {
        config(['suite_import.organigramma_api.url' => 'https://oam.test/api/organigramma', 'suite_import.organigramma_api.key' => 'k']);

        Http::fake([
            'oam.test/api/organigramma*' => Http::response(['persone' => [
                ['id' => 6, 'nominativo' => 'Gertrude Malpeli', 'nome' => 'Gertrude', 'cognome' => 'Malpeli', 'email' => 'g@example.test',
                    'oam' => ['codice' => 'A12345', 'nome' => 'OAM', 'data_iscrizione' => '2024-03-01', 'data_cancellazione' => null],
                    'ivass' => ['codice' => 'B000111', 'data_iscrizione' => '2023-05-02'],
                    'ruoli' => [['nome' => 'dipendente'], ['nome' => 'istruttore']], 'esterno' => false, 'attivo' => true, 'eliminato' => false],
            ]]),
        ]);

        $this->artisan('suite:import', ['--only' => ['organigramma']])->assertExitCode(0);

        $employee = Employee::query()->where('last_name', 'Malpeli')->first();
        $this->assertSame('A12345', $employee->oam_code);
        $this->assertSame(['istruttore'], $employee->employee_roles);
        $this->assertSame('2024-03-01', $employee->oam_at->toDateString());
        $this->assertSame('2023-05-02', $employee->ivass_at->toDateString());
    }

    public function test_runs_all_areas_and_prints_summary(): void
    {
        $this->seedFullSuite();

        $this->artisan('suite:import')
            ->expectsOutputToContain('ruoli')
            ->expectsOutputToContain('organigramma')
            ->expectsOutputToContain('agenti')
            ->expectsOutputToContain('banche')
            ->expectsOutputToContain('Creati')
            ->assertExitCode(0);

        $this->assertSame(1, Employee::query()->count());
        $this->assertSame(1, ExternalProcessor::query()->count());
        $this->assertSame(1, ClientController::query()->count());
    }

    public function test_all_areas_create_expected_records_and_table_values(): void
    {
        $this->seedFullSuite();

        $this->artisan('suite:import')
            ->expectsTable(['Area', 'Creati', 'Aggiornati', 'Invariati', 'Disattivati', 'Saltati'], [
                ['ruoli', 1, 0, 0, 0, 0],
                ['organigramma', 1, 0, 0, 0, 0],
                ['agenti', 1, 0, 0, 0, 0],
                ['banche', 1, 0, 0, 0, 0],
            ])
            ->assertExitCode(0);

        $processor = ExternalProcessor::query()->firstOrFail();
        $this->assertSame(ExternalProcessorImporter::SOURCE_SYSTEM, $processor->source_system);
        $this->assertNotNull($processor->source_id);
        $bank = ClientController::query()->firstOrFail();
        $this->assertSame(ClientControllerImporter::SOURCE_SYSTEM, $bank->source_system);
        $this->assertNotNull($bank->source_id);
    }

    public function test_area_failure_aborts_remaining_areas_for_that_company_only(): void
    {
        $this->seedFullSuite();
        $this->app->bind(EmployeeImporter::class, fn () => new class extends EmployeeImporter
        {
            public function import(Company $local, SuiteCompany $suite): ImportReport
            {
                throw new RuntimeException('boom');
            }
        });

        $this->artisan('suite:import', ['--only' => ['organigramma', 'agenti', 'banche']])
            ->expectsOutputToContain('Area organigramma: boom')
            ->assertExitCode(1);

        $this->assertSame(0, ExternalProcessor::query()->count());
        $this->assertSame(0, ClientController::query()->count());
    }

    public function test_company_column_is_shown_with_ids_when_several_companies(): void
    {
        $this->seedFullSuite();
        $otherSuiteId = $this->suiteInsert('companies', ['name' => 'Altra S.r.l.', 'piva' => '11111111111', 'vat_number' => '00000000000']);
        $otherLocal = Company::factory()->create(['vat_number' => '11111111111']);
        $this->suiteInsert('clientis', ['company_id' => $otherSuiteId, 'name' => 'Banca Gamma', 'piva' => '05555555555', 'is_active' => 1]);
        $firstLocal = Company::query()->where('vat_number', '10282211001')->firstOrFail();
        config(['suite_import.company_vat_numbers' => ['10282211001', '11111111111']]);

        $this->artisan('suite:import', ['--only' => ['banche']])
            ->expectsTable(['Area', 'Società', 'Creati', 'Aggiornati', 'Invariati', 'Disattivati', 'Saltati'], [
                ['banche', (string) $firstLocal->id, 1, 0, 0, 0, 0],
                ['banche', (string) $otherLocal->id, 1, 0, 0, 0, 0],
            ])
            ->assertExitCode(0);
    }

    public function test_empty_only_value_is_invalid(): void
    {
        $this->artisan('suite:import', ['--only' => ['']])
            ->expectsOutputToContain('Area non valida: (vuota)')
            ->assertExitCode(1);
    }

    public function test_only_option_runs_selected_area(): void
    {
        $this->seedFullSuite();

        $this->artisan('suite:import', ['--only' => ['banche']])->assertExitCode(0);

        $this->assertSame(0, Employee::query()->count());
        $this->assertSame(0, ExternalProcessor::query()->count());
        $this->assertSame(1, ClientController::query()->count());
        $this->assertSame(0, EmployeeType::query()->where('name', 'ruolo suite nuovo')->count());
    }

    public function test_only_option_is_repeatable(): void
    {
        $this->seedFullSuite();

        $this->artisan('suite:import', ['--only' => ['ruoli', 'agenti']])
            ->expectsOutputToContain('agenti')
            ->assertExitCode(0);

        $this->assertSame(1, ExternalProcessor::query()->count());
        $this->assertSame(0, Employee::query()->count());
    }

    public function test_invalid_only_option_fails_listing_valid_areas(): void
    {
        $this->artisan('suite:import', ['--only' => ['pippo']])
            ->expectsOutputToContain('Area non valida: pippo')
            ->expectsOutputToContain('ruoli, organigramma, agenti, banche')
            ->assertExitCode(1);
    }

    public function test_fails_when_company_missing_in_suite_but_ends_gracefully(): void
    {
        $this->seedFullSuite();
        config(['suite_import.company_vat_numbers' => ['99999999999', '10282211001']]);
        Company::factory()->create(['vat_number' => '99999999999']);

        $this->artisan('suite:import')
            ->expectsOutputToContain('assente nella suite')
            ->assertExitCode(1);

        $this->assertSame(1, Employee::query()->count());
    }

    public function test_shows_company_column_only_with_several_companies(): void
    {
        $this->artisan('suite:import', ['--only' => ['banche']])
            ->doesntExpectOutputToContain('Società')
            ->assertExitCode(0);
    }

    public function test_role_phase_is_atomic(): void
    {
        $before = EmployeeType::query()->count();

        $this->app->bind(RoleImporter::class, fn () => new class extends RoleImporter
        {
            public function import(): ImportReport
            {
                EmployeeType::query()->create(['name' => 'ruolo a meta']);

                throw new RuntimeException('boom');
            }
        });

        $this->artisan('suite:import', ['--only' => ['ruoli']])
            ->expectsOutputToContain('nessun dato dei ruoli salvato')
            ->assertExitCode(1);

        $this->assertSame($before, EmployeeType::query()->count());
    }

    public function test_import_never_creates_local_resources(): void
    {
        $this->seedFullSuite();

        $this->artisan('suite:import')->assertExitCode(0);

        $this->assertSame(0, Resource::query()->count());
        $this->assertSame(1, EmployeeType::query()->where('name', 'ruolo suite nuovo')->count());
    }

    public function test_non_admin_user_with_imported_role_keeps_plan_access_after_import(): void
    {
        $this->seedFullSuite();
        $this->artisan('suite:import')->assertExitCode(0);

        $user = User::factory()->create(['role' => UserRole::USER]);
        $employee = Employee::query()->create([
            'company_id' => Company::query()->value('id'),
            'user_id' => $user->id,
            'first_name' => 'Luca',
            'last_name' => 'Bianchi',
            'employee_roles' => ['ruolo suite nuovo'],
        ]);
        $this->assertNotEmpty(resolveUserEmployeeTypeIds($user->fresh()));
        config(['plan.type' => 'FULL']);
        $this->actingAs($user);

        $this->assertTrue(checkPiano('employees'));
    }

    public function test_second_run_is_idempotent(): void
    {
        $this->seedFullSuite();

        $this->artisan('suite:import')->assertExitCode(0);
        $counts = [Employee::query()->count(), ExternalProcessor::query()->count()];

        $this->artisan('suite:import')->assertExitCode(0);

        $this->assertSame($counts, [Employee::query()->count(), ExternalProcessor::query()->count()]);
    }

    public function test_second_run_reports_zero_created(): void
    {
        $this->seedFullSuite();
        $this->artisan('suite:import', ['--only' => ['agenti']])->assertExitCode(0);

        $this->artisan('suite:import', ['--only' => ['agenti']])
            ->expectsTable(['Area', 'Creati', 'Aggiornati', 'Invariati', 'Disattivati', 'Saltati'], [['agenti', 0, 0, 1, 0, 0]])
            ->assertExitCode(0);
    }

    public function test_is_scheduled_weekly_without_overlapping(): void
    {
        $event = collect(app(Schedule::class)->events())
            ->first(fn ($event) => str_contains((string) $event->command, 'suite:import'));

        $this->assertNotNull($event);
        $this->assertSame('30 3 * * 0', $event->expression);
        $this->assertTrue($event->withoutOverlapping);
    }

    public function test_caps_printed_warnings_and_logs_only_counts(): void
    {
        for ($i = 0; $i < 55; $i++) {
            $this->suiteInsert('fornitoris', ['company_id' => $this->suiteCompanyId, 'name' => "Agenzia {$i}", 'is_active' => 1]);
        }

        Log::spy();

        $this->artisan('suite:import', ['--only' => ['agenti']])
            ->expectsOutputToContain('… e altri 5 avvisi')
            ->assertExitCode(0);

        Log::shouldHaveReceived('info')->once()->withArgs(
            fn (string $message, array $context): bool => ! str_contains(json_encode($context), 'senza partita')
                && $context['agenti#'.Company::query()->value('id')]['skipped'] === 55
        );
    }
}
