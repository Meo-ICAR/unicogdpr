<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ExternalProcessor;
use App\Services\DocumentGeneratorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class CallCenterDocumentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_call_center_supplier_gets_call_center_templates(): void
    {
        $company = Company::factory()->create(['name' => 'Races Test Srl']);
        $processor = ExternalProcessor::create([
            'company_id' => $company->id,
            'name' => 'Consult Test Srls',
            'legal_representative' => 'Mario Rossi',
            'processing_description' => 'CALL CENTER in appalto: telemarketing e presa appuntamenti',
            'contract_date' => '2026-06-01',
        ]);

        $used = [];
        View::composer('documents.*', function ($view) use (&$used): void {
            $used[] = $view->name();
        });

        $generator = app(DocumentGeneratorService::class);

        foreach (['generateNominaResponsabileEsterno', 'generateIstruzioniResponsabile', 'generateQuestionarioDueDiligence'] as $method) {
            $this->assertStringStartsWith('%PDF', $generator->{$method}($processor)->output());
        }

        $this->assertContains('documents.call-center-nomina', $used);
        $this->assertContains('documents.call-center-istruzioni', $used);
        $this->assertContains('documents.call-center-questionario', $used);
    }

    public function test_generic_supplier_keeps_generic_templates(): void
    {
        $company = Company::factory()->create();
        $processor = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'Studio Rossi', 'processing_description' => 'Consulenza fiscale']);

        $used = [];
        View::composer('documents.*', function ($view) use (&$used): void {
            $used[] = $view->name();
        });

        app(DocumentGeneratorService::class)->generateIstruzioniResponsabile($processor)->output();

        $this->assertContains('documents.istruzioni-responsabile', $used);
        $this->assertNotContains('documents.call-center-istruzioni', $used);
    }
}
