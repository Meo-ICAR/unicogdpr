<?php

namespace Tests\Feature;

use App\Filament\Resources\DataBreaches\DataBreachResource;
use App\Filament\Widgets\BreachSlaWidget;
use App\Models\Company;
use App\Models\DataBreach;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class BreachSlaWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_incident_name_links_to_the_breach_record_of_its_company(): void
    {
        $this->actingAs(User::factory()->create());
        $company = Company::factory()->create();
        Filament::setTenant($company);
        $breach = DataBreach::factory()->create([
            'company_id' => $company->id,
            'is_notifiable_to_authority' => true,
            'authority_notified_at' => null,
            'discovered_at' => now()->subHours(10),
        ]);

        $url = DataBreachResource::getUrl('edit', ['record' => $breach], tenant: $company);

        Livewire::test(BreachSlaWidget::class)
            ->assertCanSeeTableRecords([$breach])
            ->assertSeeHtml('href="'.$url.'"');
    }
}
