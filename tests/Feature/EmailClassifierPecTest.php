<?php

namespace Tests\Feature;

use App\Enums\EmailClassification;
use App\Models\IncomingEmail;
use App\Services\Mail\EmailClassifier;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class EmailClassifierPecTest extends TestCase
{
    use DatabaseTransactions;

    public function test_pec_di_trasporto_si_classifica_dal_messaggio_originale(): void
    {
        config(['filesystems.disks.private.root' => sys_get_temp_dir().'/pec-test-'.uniqid()]);
        $email = IncomingEmail::factory()->create([
            'from_email' => 'posta-certificata@pec.aruba.it',
            'subject' => 'POSTA CERTIFICATA: Fw:Contestazione contratto',
            'body_text' => 'Il messaggio originale è incluso in allegato.',
        ]);
        $eml = "From: cliente@pec.it\r\nSubject: Contestazione\r\nContent-Type: text/plain; charset=utf-8\r\nContent-Transfer-Encoding: quoted-printable\r\n\r\nRichiesta di cancellazione dei dati personali.\r\n";
        $tmp = tempnam(sys_get_temp_dir(), 'pec').'.eml';
        file_put_contents($tmp, $eml);
        $email->addMedia($tmp)->usingFileName('postacert.eml')->toMediaCollection('email_attachments');

        $this->assertSame(EmailClassification::DsarErasure, app(EmailClassifier::class)->classify($email->fresh()));
    }

    public function test_richiesta_di_non_ricevere_comunicazioni_e_opposizione(): void
    {
        $email = new IncomingEmail(['subject' => 'Annullamento iscrizione', 'body_text' => 'Buonasera, la presente per comunicare di non inoltrare qualsiasi tipo di comunicazione al mio indirizzo mail.', 'from_email' => 'persona@example.test']);

        $this->assertSame(EmailClassification::DsarObjection, app(EmailClassifier::class)->classify($email));
    }
}
