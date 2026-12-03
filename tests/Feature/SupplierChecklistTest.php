<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\ExternalProcessor;
use App\Services\SupplierChecklist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SupplierChecklistTest extends TestCase
{
    use RefreshDatabase;

    private int $taskId;

    protected function setUp(): void
    {
        parent::setUp();

        $suite = DB::connection('unicosuite');
        $suite->table('document_requirements')->where('task_id', $suite->table('tasks')->where('name', SupplierChecklist::TASK_NAME)->value('id'))->delete();
        $suite->table('tasks')->where('name', SupplierChecklist::TASK_NAME)->delete();

        $this->taskId = $suite->table('tasks')->insertGetId([
            'name' => SupplierChecklist::TASK_NAME,
            'taskable' => 'external_processor',
            'is_active' => 1,
        ]);

        foreach ([['Nomina Responsabile', 1, 'base'], ['Elenco sub-responsabili e autorizzazione', 1, 'base'], ['Certificazione di sicurezza fornitore (ISO 27001 / SOC 2)', 0, 'base']] as $index => [$name, $required, $phase]) {
            $typeId = $suite->table('document_types')->where('name', $name)->value('id')
                ?? $suite->table('document_types')->insertGetId(['name' => $name, 'slug' => str($name)->slug()->toString()]);

            $suite->table('document_requirements')->insert([
                'task_id' => $this->taskId,
                'document_type_id' => $typeId,
                'is_required' => $required,
                'sort_order' => ($index + 1) * 10,
                'phase' => $phase,
            ]);
        }
    }

    protected function tearDown(): void
    {
        DB::connection('unicosuite')->table('document_requirements')->where('task_id', $this->taskId)->delete();
        DB::connection('unicosuite')->table('tasks')->where('id', $this->taskId)->delete();

        parent::tearDown();
    }

    public function test_checklist_marks_filed_documents_and_ignores_pending_ones(): void
    {
        $company = Company::factory()->create();
        $supplier = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'Fornitore', 'is_active' => true]);
        $type = DocumentType::query()->firstOrCreate(['name' => 'Nomina Responsabile'], ['slug' => 'nomina-responsabile']);
        Document::create([
            'company_id' => $company->id,
            'documentable_type' => 'external_processor',
            'documentable_id' => $supplier->id,
            'document_type_id' => $type->id,
            'name' => 'Nomina',
            'status' => 'pending',
        ]);

        $checklist = app(SupplierChecklist::class);

        $this->assertSame(['filed' => 0, 'total' => 2], $checklist->summary($supplier));

        Document::query()->where('documentable_id', $supplier->id)->update(['status' => 'valid']);
        $supplier->update(['sub_processors_list_url' => 'https://example.test/sub']);

        $this->assertSame(['filed' => 2, 'total' => 2], app(SupplierChecklist::class)->summary($supplier->fresh()));
        $this->assertCount(3, app(SupplierChecklist::class)->for($supplier));
    }

    public function test_nomination_integrated_in_contract_counts_as_filed(): void
    {
        $company = Company::factory()->create();
        $supplier = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'Grande', 'is_active' => true, 'has_dpa_signed' => true]);

        $this->assertSame(['filed' => 1, 'total' => 2], app(SupplierChecklist::class)->summary($supplier));
    }

    public function test_training_phase_becomes_required_only_for_training_providers(): void
    {
        $suite = DB::connection('unicosuite');
        $typeId = $suite->table('document_types')->insertGetId(['name' => 'Tipo formazione test', 'slug' => 'tipo-formazione-test']);
        $suite->table('document_requirements')->insert(['task_id' => $this->taskId, 'document_type_id' => $typeId, 'is_required' => 0, 'sort_order' => 99, 'phase' => 'formazione']);

        try {
            $company = Company::factory()->create();
            $generic = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'Generico', 'is_active' => true]);
            $training = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'Formazione', 'is_active' => true, 'is_training_provider' => true]);

            $this->assertSame(2, app(SupplierChecklist::class)->summary($generic)['total']);
            $this->assertSame(3, (new SupplierChecklist)->summary($training)['total']);
        } finally {
            $suite->table('document_requirements')->where('document_type_id', $typeId)->delete();
            $suite->table('document_types')->where('id', $typeId)->delete();
        }
    }
}
