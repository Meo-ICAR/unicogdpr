<?php

namespace Tests\Feature;

use App\Filament\Resources\MailAccounts\Pages\CreateMailAccount;
use App\Models\Company;
use App\Models\MailAccount;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CreateMailAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_mail_account_belongs_to_current_tenant(): void
    {
        $this->actingAs(User::factory()->create());
        $company = Company::factory()->create();
        Filament::setTenant($company);

        Livewire::test(CreateMailAccount::class)
            ->fillForm([
                'name' => 'Privacy',
                'type' => 'email',
                'email_address' => 'privacy@example.test',
                'auth_type' => 'password',
                'imap_host' => 'imap.example.test',
                'imap_port' => 993,
                'imap_encryption' => 'ssl',
                'imap_username' => 'privacy@example.test',
                'imap_password' => 'secret',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertSame($company->id, MailAccount::firstOrFail()->company_id);
    }
}
