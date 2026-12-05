<?php

namespace Tests\Feature;

use App\Filament\Resources\Employees\Pages\ListEmployees;
use App\Models\Company;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Livewire\Livewire;
use Tests\TestCase;

class EmployeeOrganigrammaSyncActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_il_pulsante_lancia_l_import_dell_organigramma(): void
    {
        $company = Company::factory()->create();
        $this->actingAs(User::factory()->create());
        Filament::setTenant($company);

        Artisan::shouldReceive('call')->once()->with('suite:import', ['--only' => ['organigramma']])->andReturn(0);

        Livewire::test(ListEmployees::class)
            ->callAction('sync_organigramma')
            ->assertNotified('Organigramma aggiornato');
    }
}
