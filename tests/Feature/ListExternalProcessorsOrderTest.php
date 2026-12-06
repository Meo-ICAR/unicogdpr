<?php

namespace Tests\Feature;

use App\Filament\Resources\ExternalProcessors\Pages\ListExternalProcessors;
use App\Models\Company;
use App\Models\ExternalProcessor;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ListExternalProcessorsOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_suppliers_are_listed_alphabetically_by_default(): void
    {
        $this->actingAs(User::factory()->create());
        $company = Company::factory()->create();
        Filament::setTenant($company);

        $zeta = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'ZETA SRL']);
        $alfa = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'ALFA SRL']);
        $mario = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'MARIO SRL']);

        Livewire::test(ListExternalProcessors::class)
            ->assertCanSeeTableRecords([$alfa, $mario, $zeta], inOrder: true);
    }
}
