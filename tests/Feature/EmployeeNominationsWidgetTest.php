<?php

namespace Tests\Feature;

use App\Filament\Widgets\EmployeeNominationsWidget;
use App\Models\Company;
use App\Models\Document;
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
            ->assertSee('In attesa firma')
            ->assertSee('Da inviare')
            ->assertSee('Istruttore')
            ->assertSee('01/03/2024')
            ->filterTable('nomination_state', 'to_send')
            ->assertCanSeeTableRecords([$toSend])
            ->assertCanNotSeeTableRecords([$pending, $filed, $missing])
            ->assertTableActionExists('export');
    }
}
