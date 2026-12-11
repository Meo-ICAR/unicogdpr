<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Employee;
use App\Models\ExternalProcessor;
use App\Services\DocumentGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class OamCollaboratorDocumentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_oam_collaborator_gets_oam_templates(): void
    {
        $company = Company::factory()->create(['name' => 'Races Test Srl']);
        $processor = ExternalProcessor::create([
            'company_id' => $company->id,
            'name' => 'Mario Rossi (agente)',
            'processing_description' => 'Collaboratore della rete OAM: promozione e collocamento finanziamenti',
        ]);

        $used = [];
        View::composer('documents.*', function ($view) use (&$used): void {
            $used[] = $view->name();
        });

        $generator = app(DocumentGeneratorService::class);

        foreach (['generateNominaResponsabileEsterno', 'generateIstruzioniResponsabile', 'generateQuestionarioDueDiligence'] as $method) {
            $this->assertStringStartsWith('%PDF', $generator->{$method}($processor)->output());
        }

        $this->assertContains('documents.oam-collaboratore-nomina', $used);
        $this->assertContains('documents.oam-collaboratore-istruzioni', $used);
        $this->assertContains('documents.oam-collaboratore-questionario', $used);
    }

    public function test_istruttore_gets_back_office_designation(): void
    {
        $company = Company::factory()->create();
        $employee = Employee::create([
            'company_id' => $company->id,
            'first_name' => 'Anna',
            'last_name' => 'Verdi',
            'employee_roles' => ['istruttore'],
        ]);

        $used = [];
        View::composer('documents.*', function ($view) use (&$used): void {
            $used[] = $view->name();
        });

        $pdf = app(DocumentGeneratorService::class)->generateNominaIncaricato($employee);

        $this->assertStringStartsWith('%PDF', $pdf->output());
        $this->assertContains('documents.nomina-incaricato-istruttoria', $used);
    }

    public function test_istruttore_with_oam_registration_gets_mixed_profile(): void
    {
        $company = Company::factory()->create();
        $employee = Employee::create([
            'company_id' => $company->id,
            'first_name' => 'Luca',
            'last_name' => 'Bianchi',
            'employee_roles' => ['istruttore'],
            'oam_code' => 'M123456',
        ]);

        $used = [];
        View::composer('documents.*', function ($view) use (&$used): void {
            $used[] = $view->name();
        });

        $this->assertStringStartsWith('%PDF', app(DocumentGeneratorService::class)->generateNominaIncaricato($employee)->output());
        $this->assertContains('documents.nomina-incaricato-istruttoria-agente', $used);
    }

    public function test_istruttore_with_commercial_role_gets_mixed_profile(): void
    {
        $company = Company::factory()->create();
        $employee = Employee::create([
            'company_id' => $company->id,
            'first_name' => 'Anna',
            'last_name' => 'Rossi',
            'employee_roles' => ['dipendente', 'istruttore', 'commerciale'],
        ]);

        $used = [];
        View::composer('documents.*', function ($view) use (&$used): void {
            $used[] = $view->name();
        });

        $this->assertStringStartsWith('%PDF', app(DocumentGeneratorService::class)->generateNominaIncaricato($employee)->output());
        $this->assertContains('documents.nomina-incaricato-istruttoria-agente', $used);
    }

    public function test_istruttoria_nomination_shows_the_assigned_branch(): void
    {
        $company = Company::factory()->create();
        $branch = Branch::create(['company_id' => $company->id, 'name' => 'Sede di Pescara', 'branchable_type' => 'company', 'branchable_id' => $company->id]);
        $employee = Employee::create(['company_id' => $company->id, 'branch_id' => $branch->id, 'first_name' => 'Anna', 'last_name' => 'Rossi', 'employee_roles' => ['istruttore']]);

        $html = $this->renderedHtml(fn () => app(DocumentGeneratorService::class)->generateNominaIncaricato($employee));

        $this->assertStringContainsString('Sede di Pescara', $html);
    }

    public function test_oam_registration_number_is_not_printed_but_date_is(): void
    {
        $company = Company::factory()->create();
        $employee = Employee::create(['company_id' => $company->id, 'first_name' => 'Anna', 'last_name' => 'Rossi', 'employee_roles' => ['istruttore'], 'oam_code' => 'M123456', 'oam_at' => '2024-01-10']);

        $html = $this->renderedHtml(fn () => app(DocumentGeneratorService::class)->generateNominaIncaricato($employee));

        $this->assertStringContainsString('Agente OAM, iscritto OAM dal 10/01/2024 e Istruttoria', $html);
        $this->assertStringNotContainsString('M123456', $html);
    }

    public function test_ivass_registration_is_stated_without_number(): void
    {
        $company = Company::factory()->create();
        $employee = Employee::create(['company_id' => $company->id, 'first_name' => 'Anna', 'last_name' => 'Rossi', 'employee_roles' => ['istruttore'], 'oam_at' => '2024-01-10', 'ivass_code' => 'B000111', 'ivass_at' => '2023-05-02']);

        $html = $this->renderedHtml(fn () => app(DocumentGeneratorService::class)->generateNominaIncaricato($employee));

        $this->assertStringContainsString('iscritto OAM dal 10/01/2024, iscritto IVASS e Istruttoria', $html);
        $this->assertStringNotContainsString('B000111', $html);
        $this->assertStringNotContainsString('02/05/2023', $html);
    }

    public function test_missing_supplier_tax_codes_are_omitted_and_employee_tax_code_is_never_printed(): void
    {
        $company = Company::factory()->create(['vat_number' => '12345678901']);
        $processor = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'Studio Senza Partita Iva', 'address' => 'Via Roma 1, Como']);
        $employee = Employee::create(['company_id' => $company->id, 'first_name' => 'Anna', 'last_name' => 'Rossi', 'tax_code' => 'RSSNNA80A41F839X', 'employee_roles' => ['istruttore', 'commerciale']]);
        $generator = app(DocumentGeneratorService::class);

        $nomina = $this->renderedHtml(fn () => $generator->generateNominaResponsabileEsterno($processor, ['software' => true]));
        $agente = $this->renderedHtml(fn () => $generator->generateNominaIncaricato($employee));

        $this->assertStringContainsString('Studio Senza Partita Iva', $nomina);
        $this->assertStringContainsString('sede legale in Via Roma 1, Como, in persona', $nomina);
        $this->assertStringContainsString('Anna Rossi', $agente);
        $this->assertStringNotContainsString('RSSNNA80A41F839X', $agente);
    }

    private function renderedHtml(callable $generate): string
    {
        $captured = null;
        View::composer('documents.*', function ($view) use (&$captured): void {
            $captured ??= ['name' => $view->name(), 'data' => $view->getData()];
        });

        $generate()->output();

        return view($captured['name'], $captured['data'])->render();
    }

    public function test_sub_processors_are_listed_in_the_authorization(): void
    {
        $company = Company::factory()->create();
        $processor = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'Ancora Test Srl']);

        $html = view('documents.autorizzazione-subresponsabili', [
            'company' => $company,
            'processor' => $processor,
            'date' => now(),
            'legalRepresentative' => null,
            'general' => true,
            'subProcessors' => [['name' => 'Hassisto S.r.l.', 'service' => 'Suite UnicoCompliance', 'location' => 'SEE']],
        ])->render();

        $this->assertStringContainsString('Hassisto S.r.l.', $html);
    }

    public function test_software_documents_omit_oam_references_for_a_company_not_registered_with_oam(): void
    {
        $company = Company::factory()->create(['is_oam_registered' => false]);
        $processor = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'Valecla S.r.l.']);

        $html = $this->renderedHtml(fn () => app(DocumentGeneratorService::class)->generateNominaResponsabileEsterno($processor, ['software' => true]));
        $this->assertStringNotContainsString('Elenco dei Mediatori Creditizi', $html);
        $this->assertStringNotContainsString('mediazione creditizia', $html);
        $this->assertStringNotContainsString("vigilanza dell'OAM", $html);

        $instructions = $this->renderedHtml(fn () => app(DocumentGeneratorService::class)->generateIstruzioniResponsabile($processor, ['software' => true]));
        $this->assertStringNotContainsString('Mediazione Creditizia', $instructions);
        $this->assertStringNotContainsString('mediazione creditizia', $instructions);
        $this->assertStringNotContainsString('Elenco dei Mediatori Creditizi', $instructions);

        $registered = Company::factory()->create(['is_oam_registered' => true]);
        $processor2 = ExternalProcessor::create(['company_id' => $registered->id, 'name' => 'Valecla S.r.l.']);
        $html2 = $this->renderedHtml(fn () => app(DocumentGeneratorService::class)->generateNominaResponsabileEsterno($processor2, ['software' => true]));
        $this->assertStringContainsString('Elenco dei Mediatori Creditizi', $html2);
    }

    public function test_oam_collaborator_documents_show_special_clauses_only_when_given(): void
    {
        $company = Company::factory()->create();
        $processor = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'Mario Bianchi (agente)', 'processing_description' => 'Collaboratore della rete OAM: promozione finanziamenti']);
        $generator = app(DocumentGeneratorService::class);

        $with = $this->renderedHtml(fn () => $generator->generateNominaResponsabileEsterno($processor, ['special_clauses' => ['Clausola di prova sul CRM proprio.']]));
        $without = $this->renderedHtml(fn () => $generator->generateNominaResponsabileEsterno($processor));
        $instructions = $this->renderedHtml(fn () => $generator->generateIstruzioniResponsabile($processor, ['special_clauses' => ['Clausola di prova sul CRM proprio.']]));

        $this->assertStringContainsString('Clausole particolari', $with);
        $this->assertStringContainsString('Clausola di prova sul CRM proprio.', $with);
        $this->assertStringContainsString('Clausola di prova sul CRM proprio.', $instructions);
        $this->assertStringNotContainsString('Clausole particolari', $without);
    }
}
