<?php

namespace Tests\Feature;

use App\Contracts\ImapConnector;
use App\Enums\EmailClassification;
use App\Filament\Resources\ComplaintRegistries\ComplaintRegistryResource;
use App\Filament\Resources\IncomingEmails\IncomingEmailResource;
use App\Jobs\FetchMailAccountJob;
use App\Models\Company;
use App\Models\ComplaintRegistry;
use App\Models\DataSubjectRequest;
use App\Models\IncomingEmail;
use App\Models\MailAccount;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\Support\FakeImapConnectionFactory;
use Tests\Support\FakeImapMessage;
use Tests\TestCase;

require_once __DIR__.'/../Support/FakeImap.php';

/**
 * ComplaintRegistry vive sulla connessione condivisa mysql_unicooam (non
 * coperta da RefreshDatabase): i test che creano reclami avvolgono quella
 * connessione in una transazione esplicita, annullata in tearDown.
 */
class FetchMailAccountJobTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('private');
        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        DB::rollBack();

        parent::tearDown();
    }

    private function bindImap(array $messages): void
    {
        $this->app->bind(ImapConnector::class, fn () => new FakeImapConnectionFactory($messages));
    }

    public function test_skips_attachment_exceeding_size_limit_and_keeps_email(): void
    {
        config(['media-library.max_file_size' => 10]);

        $account = MailAccount::factory()->create();

        $this->bindImap([
            new FakeImapMessage(
                fromMail: 'fornitore@example.com',
                subject: 'Preventivo servizi di pulizia',
                textBody: 'In allegato il preventivo.',
                messageId: 'big-attachment@example.com',
                attachments: [['name' => 'grande.txt', 'content' => str_repeat('a', 100)]],
            ),
            new FakeImapMessage(
                fromMail: 'altro@example.com',
                subject: 'Seconda email',
                textBody: 'Testo.',
                messageId: 'after-big@example.com',
            ),
        ]);

        FetchMailAccountJob::dispatchSync($account);

        $this->assertSame(2, IncomingEmail::count());
        $this->assertCount(0, IncomingEmail::where('message_id', 'big-attachment@example.com')->first()->getMedia('email_attachments'));
    }

    public function test_subject_with_complain_opens_a_complaint_linked_to_the_email(): void
    {
        $account = MailAccount::factory()->create();

        $this->bindImap([
            new FakeImapMessage(
                fromMail: 'marketing@example.com',
                subject: 'R: Complain Depuratori - Utenza +39 3381480207 (Claudio Paveri)',
                textBody: 'Trasmetto la ricevuta arrivata sul nostro CRM.',
                messageId: 'complain-1@example.com',
            ),
        ]);

        FetchMailAccountJob::dispatchSync($account);

        $email = IncomingEmail::where('message_id', 'complain-1@example.com')->first();

        $this->assertSame(EmailClassification::Complaint, $email->classification);
        $this->assertNotNull($email->complaint_registry_id);
        $this->assertSame(1, ComplaintRegistry::count());
    }

    public function test_archives_emails_and_creates_dsar_only_for_dsar_classes(): void
    {
        $account = MailAccount::factory()->create();

        $this->bindImap([
            new FakeImapMessage(
                fromMail: 'interessato@example.com',
                subject: 'Esercizio del diritto di accesso ai miei dati (art. 15)',
                textBody: 'Chiedo copia dei miei dati.',
                messageId: 'dsar-1@example.com',
                attachments: [['name' => 'documento.txt', 'content' => 'ciao']],
            ),
            new FakeImapMessage(
                fromMail: 'fornitore@example.com',
                subject: 'Preventivo servizi di pulizia',
                textBody: 'In allegato il preventivo.',
                messageId: 'other-1@example.com',
            ),
        ]);

        FetchMailAccountJob::dispatchSync($account);

        $this->assertSame(2, IncomingEmail::count());
        $this->assertSame(1, DataSubjectRequest::count());

        $dsarEmail = IncomingEmail::where('message_id', 'dsar-1@example.com')->first();
        $this->assertSame(EmailClassification::DsarAccess, $dsarEmail->classification);
        $this->assertNotNull($dsarEmail->data_subject_request_id);
        $this->assertCount(1, $dsarEmail->getMedia('email_attachments'));
        $this->assertSame('access', $dsarEmail->dataSubjectRequest->request_type);

        $otherEmail = IncomingEmail::where('message_id', 'other-1@example.com')->first();
        $this->assertSame(EmailClassification::Other, $otherEmail->classification);
        $this->assertNull($otherEmail->data_subject_request_id);

        $this->assertNotNull($account->fresh()->last_synced_at);
    }

    public function test_truncates_subject_longer_than_column_limit(): void
    {
        $account = MailAccount::factory()->create();

        $this->bindImap([new FakeImapMessage(subject: str_repeat('a', 400), messageId: 'long-subject@example.com')]);

        FetchMailAccountJob::dispatchSync($account);

        $this->assertSame(255, mb_strlen(IncomingEmail::firstOrFail()->subject));
    }

    public function test_imports_messages_already_marked_as_read(): void
    {
        $account = MailAccount::factory()->create();
        $message = new FakeImapMessage(
            messageId: 'already-read@example.com',
            attachments: [['name' => 'istanza.pdf', 'content' => 'pdf']],
        );
        $message->seen = true;

        $this->bindImap([$message]);

        FetchMailAccountJob::dispatchSync($account);

        $email = IncomingEmail::where('message_id', 'already-read@example.com')->firstOrFail();
        $this->assertCount(1, $email->getMedia('email_attachments'));
    }

    public function test_second_run_is_idempotent(): void
    {
        $account = MailAccount::factory()->create();
        $messages = [new FakeImapMessage(messageId: 'dup-1@example.com')];

        $this->bindImap($messages);
        FetchMailAccountJob::dispatchSync($account);

        $this->bindImap($messages);
        FetchMailAccountJob::dispatchSync($account);

        $this->assertSame(1, IncomingEmail::count());
    }

    public function test_auto_create_dsar_can_be_disabled(): void
    {
        config()->set('gdpr.auto_create_dsar', false);
        $account = MailAccount::factory()->create();

        $this->bindImap([
            new FakeImapMessage(
                subject: 'Richiesta di cancellazione - diritto all\'oblio art. 17',
                messageId: 'erase-1@example.com',
            ),
        ]);

        FetchMailAccountJob::dispatchSync($account);

        $this->assertSame(1, IncomingEmail::count());
        $this->assertSame(0, DataSubjectRequest::count());
        $this->assertSame(EmailClassification::DsarErasure, IncomingEmail::first()->classification);
    }

    public function test_creates_a_complaint_registry_event_for_complaint_classified_emails(): void
    {
        $account = MailAccount::factory()->create();

        $this->bindImap([
            new FakeImapMessage(
                fromMail: 'reclamante@example.com',
                fromName: 'Reclamante Test',
                subject: 'Reclamo per chiamata indesiderata',
                textBody: 'Vi contatto per un reclamo relativo a una chiamata non richiesta.',
                messageId: 'complaint-1@example.com',
            ),
        ]);

        FetchMailAccountJob::dispatchSync($account);

        $email = IncomingEmail::where('message_id', 'complaint-1@example.com')->first();
        $this->assertSame(EmailClassification::Complaint, $email->classification);
        $this->assertNotNull($email->complaint_registry_id);

        $complaint = $email->complaintRegistry;
        $this->assertSame(1, $complaint->event_sequence);
        $this->assertStringStartsWith('REG-'.now()->year.'-', $complaint->protocol_number);
        $this->assertSame('reclamante@example.com', $complaint->complainant_email);
    }

    public function test_second_email_in_the_same_thread_becomes_a_new_event_on_the_same_complaint(): void
    {
        $account = MailAccount::factory()->create();

        $this->bindImap([
            new FakeImapMessage(
                fromMail: 'reclamante@example.com',
                subject: 'Reclamo per chiamata indesiderata',
                textBody: 'Primo reclamo per chiamata indesiderata.',
                messageId: 'thread-1@example.com',
            ),
        ]);
        FetchMailAccountJob::dispatchSync($account);

        $this->bindImap([
            new FakeImapMessage(
                fromMail: 'reclamante@example.com',
                subject: 'Re: Reclamo per chiamata indesiderata',
                textBody: 'Sollecito il mio reclamo precedente.',
                messageId: 'thread-2@example.com',
                inReplyTo: 'thread-1@example.com',
            ),
        ]);
        FetchMailAccountJob::dispatchSync($account);

        $firstComplaint = IncomingEmail::where('message_id', 'thread-1@example.com')->first()->complaintRegistry;
        $secondComplaint = IncomingEmail::where('message_id', 'thread-2@example.com')->first()->complaintRegistry;

        $this->assertSame($firstComplaint->protocol_number, $secondComplaint->protocol_number);
        $this->assertSame(1, $firstComplaint->event_sequence);
        $this->assertSame(2, $secondComplaint->event_sequence);
        $this->assertSame(2, ComplaintRegistry::where('protocol_number', $firstComplaint->protocol_number)->count());
    }

    public function test_complaint_is_matched_to_an_open_dsar_of_the_same_requester(): void
    {
        $account = MailAccount::factory()->create();
        $dsar = DataSubjectRequest::createRequest([
            'company_id' => $account->company_id,
            'requester_name' => 'Reclamante Test',
            'requester_email' => 'reclamante@example.com',
            'request_type' => 'access',
        ]);

        $this->bindImap([
            new FakeImapMessage(
                fromMail: 'reclamante@example.com',
                subject: 'Reclamo per chiamata indesiderata',
                textBody: 'Reclamo relativo alla mia richiesta già aperta.',
                messageId: 'matched-1@example.com',
            ),
        ]);
        FetchMailAccountJob::dispatchSync($account);

        $complaint = IncomingEmail::where('message_id', 'matched-1@example.com')->first()->complaintRegistry;
        $this->assertSame($dsar->id, $complaint->data_subject_request_id);
    }

    public function test_auto_create_complaint_can_be_disabled(): void
    {
        config()->set('gdpr.auto_create_complaint', false);
        $account = MailAccount::factory()->create();

        $this->bindImap([
            new FakeImapMessage(
                subject: 'Reclamo per chiamata indesiderata',
                textBody: 'Reclamo di test.',
                messageId: 'complaint-disabled@example.com',
            ),
        ]);

        FetchMailAccountJob::dispatchSync($account);

        $email = IncomingEmail::where('message_id', 'complaint-disabled@example.com')->first();
        $this->assertSame(EmailClassification::Complaint, $email->classification);
        $this->assertNull($email->complaint_registry_id);
    }

    public function test_manual_sync_from_a_panel_tenant_keeps_the_mail_account_company(): void
    {
        $account = MailAccount::factory()->create();
        $otherTenant = Company::factory()->create();

        $panel = Filament::getPanel('admin');
        Filament::setCurrentPanel($panel);
        IncomingEmailResource::observeTenancyModelCreation($panel);
        ComplaintRegistryResource::observeTenancyModelCreation($panel);
        Filament::setTenant($otherTenant, isQuiet: true);

        $this->bindImap([
            new FakeImapMessage(
                fromMail: 'marketing@example.com',
                subject: 'R: Complain Depuratori - Utenza +39 3381480207 (Claudio Paveri)',
                textBody: 'Trasmetto la ricevuta arrivata sul nostro CRM.',
                messageId: 'tenant-1@example.com',
            ),
        ]);

        FetchMailAccountJob::dispatchSync($account);

        $email = IncomingEmail::where('message_id', 'tenant-1@example.com')->firstOrFail();
        $this->assertSame($account->company_id, $email->company_id);
        $this->assertSame($account->company_id, $email->complaintRegistry->company_id);
        $this->assertTrue(Filament::getTenant()->is($otherTenant));
    }

    public function test_overlap_lock_expires_after_the_job_timeout(): void
    {
        $job = new FetchMailAccountJob(MailAccount::factory()->create());

        $lock = $job->middleware()[0];

        $this->assertGreaterThan($job->timeout, $lock->expiresAfter);
    }
}
