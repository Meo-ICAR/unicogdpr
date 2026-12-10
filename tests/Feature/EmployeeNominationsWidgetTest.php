<?php

namespace Tests\Feature;

use App\Filament\Resources\Employees\Pages\EditEmployee;
use App\Filament\Resources\RelationManagers\DocumentsRelationManager;
use App\Filament\Widgets\EmployeeNominationsWidget;
use App\Models\Company;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Employee;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EmployeeNominationsWidgetTest extends TestCase
{
    use RefreshDatabase;

    private function employee(Company $company, string $lastName, bool $active = true): Employee
    {
        return Employee::create([
            'company_id' => $company->id,
            'first_name' => 'Mario',
            'last_name' => $lastName,
            'employee_roles' => ['istruttore'],
            'hired_at' => '2024-03-01',
            'is_active' => $active,
        ]);
    }

    private function nomination(Company $company, Employee $employee, string $status): void
    {
        Document::create([
            'company_id' => $company->id,
            'documentable_type' => 'employee',
            'documentable_id' => $employee->id,
            'document_type_id' => 20,
            'name' => "Nomina {$employee->last_name}",
            'status' => $status,
        ]);
    }

    public function test_external_people_are_listed_only_when_they_already_have_a_nomination(): void
    {
        ini_set('memory_limit', '512M');
        $this->actingAs(User::factory()->create());
        $company = Company::factory()->create();
        Filament::setTenant($company);

        $internal = $this->employee($company, 'Interno');
        $externalWithout = $this->employee($company, 'EsternoSenza');
        $externalWithout->update(['is_external' => true]);
        $externalWith = $this->employee($company, 'EsternoCon');
        $externalWith->update(['is_external' => true]);
        $this->nomination($company, $externalWith, 'pending');

        Livewire::test(EmployeeNominationsWidget::class)
            ->assertCanSeeTableRecords([$internal, $externalWith])
            ->assertCanNotSeeTableRecords([$externalWithout]);
    }

    public function test_widget_lists_active_employees_of_selected_company_with_nomination_state(): void
    {
        ini_set('memory_limit', '512M');
        $this->actingAs(User::factory()->create());
        $company = Company::factory()->create();
        $other = Company::factory()->create();
        Filament::setTenant($company);

        $pending = $this->employee($company, 'Attesa');
        $this->nomination($company, $pending, 'pending');
        $toSend = $this->employee($company, 'Bozza');
        $this->nomination($company, $toSend, 'draft');
        $filed = $this->employee($company, 'Atti');
        $this->nomination($company, $filed, 'approved');
        $missing = $this->employee($company, 'Mancante');
        $inactive = $this->employee($company, 'Cessato', false);
        $foreign = $this->employee($other, 'Altrui');

        Livewire::test(EmployeeNominationsWidget::class)
            ->assertCanSeeTableRecords([$pending, $toSend, $filed, $missing])
            ->assertCanNotSeeTableRecords([$inactive, $foreign])
            ->assertSee('Da firmare')
            ->assertSee('Da inviare')
            ->assertSee('Istruttore')
            ->assertSee('01/03/2024')
            ->filterTable('nomination_state', 'to_send')
            ->assertCanSeeTableRecords([$toSend])
            ->assertCanNotSeeTableRecords([$pending, $filed, $missing])
            ->assertTableActionExists('export');
    }

    public function test_widget_badges_count_states_and_name_links_to_filtered_documents(): void
    {
        $this->actingAs(User::factory()->create());
        $company = Company::factory()->create();
        Filament::setTenant($company);

        $this->nomination($company, $this->employee($company, 'Attesa'), 'pending');
        $this->nomination($company, $this->employee($company, 'Bozza'), 'draft');
        $this->nomination($company, $this->employee($company, 'Atti'), 'approved');
        $this->employee($company, 'Mancante');

        $badges = collect(Livewire::test(EmployeeNominationsWidget::class)->instance()->getWidgetBadges())->pluck('count', 'label');

        $this->assertSame(['Ok' => 1, 'Da inviare' => 1, 'Da firmare' => 1, 'Da predisporre' => 1], $badges->all());

        Livewire::test(EmployeeNominationsWidget::class)
            ->assertSeeHtml('relation=0')
            ->assertSeeHtml('gdpr=1');
    }

    public function test_documents_relation_manager_preselects_type_from_link_parameter(): void
    {
        $this->actingAs(User::factory()->create());
        $company = Company::factory()->create();
        Filament::setTenant($company);
        DocumentType::query()->forceCreate(['id' => 20, 'name' => 'Nomina Incaricato']);
        DocumentType::query()->forceCreate(['id' => 21, 'name' => 'Nomina Responsabile']);
        $employee = $this->employee($company, 'Link');
        $this->nomination($company, $employee, 'draft');
        $other = Document::create([
            'company_id' => $company->id,
            'documentable_type' => 'employee',
            'documentable_id' => $employee->id,
            'document_type_id' => 21,
            'name' => 'Altro documento',
            'status' => 'draft',
        ]);
        $nomination = Document::where('document_type_id', 20)->first();

        $generic = Document::create([
            'company_id' => $company->id,
            'documentable_type' => 'employee',
            'documentable_id' => $employee->id,
            'document_type_id' => DocumentType::query()->forceCreate(['id' => 99, 'name' => 'Documento qualsiasi'])->id,
            'name' => 'Non GDPR',
            'status' => 'draft',
        ]);

        Livewire::withQueryParams(['gdpr' => 1])
            ->test(DocumentsRelationManager::class, ['ownerRecord' => $employee, 'pageClass' => EditEmployee::class])
            ->assertSet('soloGdpr', true)
            ->assertCanSeeTableRecords([$nomination, $other])
            ->assertCanNotSeeTableRecords([$generic])
            ->assertTableColumnStateSet('documentType.name', 'Nomina Incaricato', $nomination);
    }

    public function test_document_name_links_to_the_document_url_when_present(): void
    {
        $this->actingAs(User::factory()->create());
        $company = Company::factory()->create();
        Filament::setTenant($company);
        $employee = $this->employee($company, 'Download');
        $this->nomination($company, $employee, 'pending');
        $document = Document::first();
        $document->update(['document_url' => 'https://drive.google.com/file/d/abc/view']);

        Livewire::test(DocumentsRelationManager::class, ['ownerRecord' => $employee, 'pageClass' => EditEmployee::class])
            ->assertSeeHtml('href="https://drive.google.com/file/d/abc/view"');
    }

    public function test_the_titolare_is_not_listed_because_he_does_not_need_a_nomination(): void
    {
        ini_set('memory_limit', '512M');
        $this->actingAs(User::factory()->create());
        $company = Company::factory()->create();
        Filament::setTenant($company);

        $titolare = $this->employee($company, 'Titolare');
        $titolare->update(['employee_roles' => ['cda', 'amministratore delegato']]);
        $operator = $this->employee($company, 'Operatore');

        $this->assertTrue($titolare->fresh()->isTitolare());
        $this->assertFalse($operator->isTitolare());

        Livewire::test(EmployeeNominationsWidget::class)
            ->assertCanSeeTableRecords([$operator])
            ->assertCanNotSeeTableRecords([$titolare]);
    }
}
