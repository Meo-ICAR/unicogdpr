<?php

namespace Tests\Feature;

use App\Filament\Resources\ExternalProcessors\Pages\EditExternalProcessor;
use App\Models\Company;
use App\Models\ExternalProcessor;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ExternalProcessorEuRepresentativeTest extends TestCase
{
    use RefreshDatabase;

    public function test_eu_representative_can_be_saved_from_the_edit_form(): void
    {
        $this->actingAs(User::factory()->create());
        $company = Company::factory()->create();
        Filament::setTenant($company);
        $processor = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'Fornitore UK Ltd']);

        Livewire::test(EditExternalProcessor::class, ['record' => $processor->getKey()])
            ->fillForm(['eu_representative' => 'Rappresentante Srl, Plovdiv, Bulgaria'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Rappresentante Srl, Plovdiv, Bulgaria', $processor->fresh()->eu_representative);
    }
}
