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

class EditExternalProcessorNullKeyTest extends TestCase
{
    use RefreshDatabase;

    public function test_call_without_component_key_is_ignored(): void
    {
        $this->actingAs(User::factory()->create());
        $company = Company::factory()->create();
        Filament::setTenant($company);
        $processor = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'Fornitore']);

        Livewire::test(EditExternalProcessor::class, ['record' => $processor->getKey()])
            ->call('callSchemaComponentMethod', null, 'getUploadedFiles')
            ->assertOk();
    }
}
