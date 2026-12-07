<?php

namespace Tests\Feature;

use App\Filament\Resources\Employees\Pages\EditEmployee;
use App\Filament\Resources\Employees\Pages\ListEmployees;
use App\Models\Company;
use App\Models\Employee;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EmployeeRolesColumnTest extends TestCase
{
    use RefreshDatabase;

    public function test_roles_are_listed_and_editable_on_the_employee(): void
    {
        $company = Company::factory()->create();
        $this->actingAs(User::factory()->create());
        Filament::setTenant($company);
        $employee = Employee::create(['company_id' => $company->id, 'first_name' => 'Anna', 'last_name' => 'Rossi', 'employee_roles' => ['istruttore', 'commerciale']]);

        Livewire::test(ListEmployees::class)
            ->assertTableColumnExists('employee_roles')
            ->assertTableColumnStateSet('employee_roles', ['istruttore', 'commerciale'], $employee)
            ->searchTable('commerciale')
            ->assertCanSeeTableRecords([$employee]);

        Livewire::test(EditEmployee::class, ['record' => $employee->id])
            ->assertFormSet(['employee_roles' => ['istruttore', 'commerciale']])
            ->fillForm(['employee_roles' => ['istruttore', 'commerciale', 'dipendente']])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(['istruttore', 'commerciale', 'dipendente'], $employee->fresh()->employee_roles);
    }
}
