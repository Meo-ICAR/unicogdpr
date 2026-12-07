<?php

namespace Tests\Feature;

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

    public function test_missing_tax_codes_are_omitted_instead_of_left_blank(): void
    {
        $company = Company::factory()->create();
        $processor = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'Studio Senza Partita Iva', 'address' => 'Via Roma 1, Como']);
        $employee = Employee::create(['company_id' => $company->id, 'first_name' => 'Anna', 'last_name' => 'Rossi', 'employee_roles' => ['istruttore', 'commerciale']]);

        $generator = app(DocumentGeneratorService::class);
        $nomina = $generator->generateNominaResponsabileEsterno($processor, ['software' => true]);
        $nomina->output();
        $html = $nomina->getDomPDF()->outputHtml();
        $incarico = $generator->generateNominaIncaricato($employee);
        $incarico->output();
        $agente = $incarico->getDomPDF()->outputHtml();

        $this->assertStringContainsString('Studio Senza Partita Iva', $html);
        $this->assertStringNotContainsString('C.F. e P.IVA', $html);
        $this->assertStringNotContainsString('C.F.:', $agente);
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
}
