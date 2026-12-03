<?php

namespace Tests\Feature;

use App\Filament\Widgets\SupplierNominationsWidget;
use App\Models\Company;
use App\Models\Document;
use App\Models\ExternalProcessor;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SupplierNominationsWidgetTest extends TestCase
{
    use RefreshDatabase;

    private function supplier(Company $company, string $name, bool $dpaSigned = false): ExternalProcessor
    {
        return ExternalProcessor::create([
            'company_id' => $company->id,
            'name' => $name,
            'has_dpa_signed' => $dpaSigned,
            'is_active' => true,
        ]);
    }

    private function document(Company $company, ExternalProcessor $supplier, int $typeId, string $status): void
    {
        Document::create([
            'company_id' => $company->id,
            'documentable_type' => 'external_processor',
            'documentable_id' => $supplier->id,
            'document_type_id' => $typeId,
            'name' => "Doc {$supplier->name} {$typeId}",
            'status' => $status,
        ]);
    }

    public function test_widget_lists_only_selected_company_suppliers_with_nomination_state(): void
    {
        $this->actingAs(User::factory()->create());
        $company = Company::factory()->create();
        $other = Company::factory()->create();
        Filament::setTenant($company);

        $pending = $this->supplier($company, 'Fornitore Attesa');
        $this->document($company, $pending, 21, 'pending');
        $filed = $this->supplier($company, 'Fornitore Atti');
        $this->document($company, $filed, 21, 'approved');
        $inContract = $this->supplier($company, 'Fornitore Contratto', true);
        $missing = $this->supplier($company, 'Fornitore Mancante');
        $this->document($company, $missing, 54, 'approved');
        $foreign = $this->supplier($other, 'Fornitore Altra Societa');

        Livewire::test(SupplierNominationsWidget::class)
            ->assertCanSeeTableRecords([$pending, $filed, $inContract, $missing])
            ->assertCanNotSeeTableRecords([$foreign])
            ->assertSee('In attesa firma')
            ->assertSee('Agli atti')
            ->assertSee('Nel contratto')
            ->assertSee('Da predisporre')
            ->filterTable('nomination_state', 'missing')
            ->assertCanSeeTableRecords([$missing])
            ->assertCanNotSeeTableRecords([$pending, $filed, $inContract]);
    }

    public function test_widget_columns_sort_and_export_action_is_available(): void
    {
        // La scrittura XLSX in test supera i 128M di default della CLI.
        ini_set('memory_limit', '512M');

        $this->actingAs(User::factory()->create());
        $company = Company::factory()->create();
        Filament::setTenant($company);
        $this->supplier($company, 'Uno');

        $widget = Livewire::test(SupplierNominationsWidget::class);

        foreach (['name', 'contract', 'contract_date', 'nomination_state'] as $column) {
            $widget->sortTable($column, 'asc')->assertHasNoErrors()
                ->sortTable($column, 'desc')->assertHasNoErrors();
        }

        $widget->assertTableActionExists('export')
            ->callTableAction('export', data: ['filename' => 'fornitori', 'writer_type' => 'xlsx'])
            ->assertHasNoTableActionErrors();
    }
}
