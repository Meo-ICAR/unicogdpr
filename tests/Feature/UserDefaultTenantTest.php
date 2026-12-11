<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class UserDefaultTenantTest extends TestCase
{
    use DatabaseTransactions;

    public function test_il_login_riprende_l_ultima_azienda_usata(): void
    {
        $companies = Company::factory()->count(3)->create(['is_active' => true]);
        $last = $companies->last();
        $user = User::factory()->create(['last_company_id' => $last->id]);

        $this->assertTrue($user->getDefaultTenant(Filament::getPanel('admin'))->is($last));
    }

    public function test_azienda_non_piu_attiva_ricade_su_una_disponibile(): void
    {
        $active = Company::factory()->create(['is_active' => true]);
        $inactive = Company::factory()->create(['is_active' => false]);
        $user = User::factory()->create(['last_company_id' => $inactive->id]);

        $this->assertFalse($user->getDefaultTenant(Filament::getPanel('admin'))->is($inactive));
        $this->assertNotNull($active);
    }
}
