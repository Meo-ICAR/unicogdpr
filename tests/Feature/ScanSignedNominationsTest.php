<?php

namespace Tests\Feature;

use App\Contracts\ImapConnector;
use App\Models\Company;
use App\Models\Document;
use App\Models\Employee;
use App\Models\MailAccount;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\Support\FakeImapConnectionFactory;
use Tests\Support\FakeImapMessage;
use Tests\TestCase;

require_once __DIR__.'/../Support/FakeImap.php';

class ScanSignedNominationsTest extends TestCase
{
    use DatabaseTransactions;

    private function setUpNomina(): array
    {
        config(['filesystems.disks.documenti.root' => sys_get_temp_dir().'/documenti-test-'.uniqid()]);
        $company = Company::factory()->create();
        MailAccount::factory()->create(['company_id' => $company->id, 'type' => 'email', 'is_active' => true, 'email_address' => 'privacy@example.test']);
        $employee = Employee::create(['company_id' => $company->id, 'first_name' => 'Mario', 'last_name' => 'Rossi', 'email' => 'mario@example.test']);
        $document = Document::create([
            'company_id' => $company->id, 'documentable_type' => 'employee', 'documentable_id' => $employee->id,
            'document_type_id' => 20, 'name' => 'Nomina Incaricato', 'status' => 'pending',
        ]);

        return [$company, $document];
    }

    private function bindMessages(array $messages): void
    {
        $this->app->bind(ImapConnector::class, fn () => new FakeImapConnectionFactory($messages));
    }

    public function test_pdf_dal_dipendente_registra_la_nomina_come_firmata(): void
    {
        [, $document] = $this->setUpNomina();
        $this->bindMessages([new FakeImapMessage(fromMail: 'mario@example.test', messageId: 'm1@x', attachments: [['name' => 'scan.pdf', 'content' => '%PDF-1.4 firmato']])]);

        $this->artisan('nomine:scan-signed')->assertSuccessful();

        $document->refresh();
        $this->assertTrue($document->is_signed);
        $this->assertSame('approved', $document->status);
        $this->assertCount(1, $document->getMedia('firmato'));
    }

    public function test_mittente_sconosciuto_o_allegato_non_pdf_non_modifica_nulla(): void
    {
        [, $document] = $this->setUpNomina();
        $this->bindMessages([
            new FakeImapMessage(fromMail: 'altri@example.test', messageId: 'm2@x', attachments: [['name' => 'scan.pdf', 'content' => '%PDF-1.4']]),
            new FakeImapMessage(fromMail: 'mario@example.test', messageId: 'm3@x', attachments: [['name' => 'foto.jpg', 'content' => 'jpg']]),
        ]);

        $this->artisan('nomine:scan-signed')->assertSuccessful();

        $this->assertFalse($document->refresh()->is_signed);
    }

    public function test_dry_run_non_scrive(): void
    {
        [, $document] = $this->setUpNomina();
        $this->bindMessages([new FakeImapMessage(fromMail: 'mario@example.test', messageId: 'm4@x', attachments: [['name' => 'scan.pdf', 'content' => '%PDF-1.4']])]);

        $this->artisan('nomine:scan-signed --dry-run')->assertSuccessful();

        $this->assertFalse($document->refresh()->is_signed);
    }
}
