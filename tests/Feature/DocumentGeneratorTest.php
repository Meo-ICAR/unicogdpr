<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\DataBreach;
use App\Models\Document;
use App\Models\Employee;
use App\Models\ExternalProcessor;
use App\Services\DocumentGeneratorService;
use App\Support\NominaRoleProfiles;
use Tests\TestCase;

class DocumentGeneratorTest extends TestCase
{
    public function test_can_generate_nomina_incaricato_pdf(): void
    {
        $service = app(DocumentGeneratorService::class);
        $employee = new Employee([
            'first_name' => 'Mario',
            'last_name' => 'Rossi',
            'job_title' => 'Operatore Telemarketing',
            'department' => 'Contact Center',
            'tax_code' => 'RSSMRA80A01H501U',
        ]);

        $employee->setRelation('company', new Company(['name' => 'Acme S.r.l.']));

        $pdf = $service->generateNominaIncaricato($employee);
        $output = $pdf->output();

        $this->assertNotEmpty($output);
        $this->assertStringStartsWith('%PDF-', $output);
    }

    public function test_can_generate_accordo_riservatezza_nda_pdf(): void
    {
        $service = app(DocumentGeneratorService::class);
        $employee = new Employee([
            'first_name' => 'Luigi',
            'last_name' => 'Verdi',
            'job_title' => 'Team Leader',
            'tax_code' => 'VRDLGU85B02H501X',
        ]);

        $employee->setRelation('company', new Company(['name' => 'Acme S.r.l.']));

        $pdf = $service->generateAccordoRiservatezza($employee);
        $output = $pdf->output();

        $this->assertNotEmpty($output);
        $this->assertStringStartsWith('%PDF-', $output);
    }

    public function test_can_generate_dpa_subresponsabile_pdf(): void
    {
        $service = app(DocumentGeneratorService::class);
        $processor = new ExternalProcessor([
            'name' => 'Cloud Provider Solutions S.r.l.',
            'vat_number' => 'IT01234567890',
            'email' => 'privacy@cloudprovider.it',
            'has_dpa_signed' => true,
            'dpa_signed_at' => now(),
            'dpa_expires_at' => now()->addYear(),
        ]);

        $processor->setRelation('company', new Company(['name' => 'Acme S.r.l.']));

        $pdf = $service->generateDpaSubresponsabile($processor);
        $output = $pdf->output();

        $this->assertNotEmpty($output);
        $this->assertStringStartsWith('%PDF-', $output);
    }

    public function test_can_generate_data_breach_dossier_pdf(): void
    {
        $service = app(DocumentGeneratorService::class);
        $breach = new DataBreach([
            'name' => 'DB-2026-001 Tentativo accesso anomalo database',
            'severity' => 'medium',
            'status' => 'investigating',
            'discovered_at' => now(),
            'is_notifiable_to_authority' => true,
            'is_notifiable_to_subjects' => false,
            'description' => 'Rilevato picco anomalo di tentativi di accesso su credenziali operatore dismesso.',
            'approximate_records_count' => 150,
        ]);

        $breach->setRelation('company', new Company(['name' => 'Acme S.r.l.']));

        $pdf = $service->generateNotificaDataBreach($breach);
        $output = $pdf->output();

        $this->assertNotEmpty($output);
        $this->assertStringStartsWith('%PDF-', $output);
    }

    public function test_role_profiles_map_known_roles_and_ignore_unknown_ones(): void
    {
        $profiles = NominaRoleProfiles::for(['Istruttore', 'ruolo inesistente', 'IT']);

        $this->assertCount(2, $profiles);
        $this->assertSame('Istruttore pratiche', $profiles[0]['titolo']);
        $this->assertSame([], NominaRoleProfiles::for(null));
    }

    public function test_nomina_incaricato_includes_role_specific_scope(): void
    {
        $employee = new Employee(['first_name' => 'Anna', 'last_name' => 'Verdi', 'employee_roles' => ['back office quinto e tfs']]);
        $employee->setRelation('company', new Company(['name' => 'Acme S.r.l.']));

        $view = view('documents.nomina-incaricato', [
            'company' => $employee->company,
            'employee' => $employee,
            'date' => now(),
            'customInstructions' => null,
            'jobTitle' => 'Operatore',
            'department' => 'Operativo',
            'roleProfiles' => NominaRoleProfiles::for($employee->employee_roles),
        ])->render();

        $this->assertStringContainsString('Back office cessione del quinto e TFS', $view);
    }

    public function test_can_generate_nomina_responsabile_esterno_and_amministratore_sistema_pdf(): void
    {
        $service = app(DocumentGeneratorService::class);
        $company = new Company(['name' => 'Acme S.r.l.']);
        $processor = new ExternalProcessor(['name' => 'Studio Bianchi', 'processing_description' => 'Consulenza contabile']);
        $processor->setRelation('company', $company);
        $employee = new Employee(['first_name' => 'Luca', 'last_name' => 'Neri']);
        $employee->setRelation('company', $company);

        $responsabile = $service->generateNominaResponsabileEsterno($processor, ['roles' => ['legale']])->output();
        $ads = $service->generateNominaAmministratoreSistema($employee, ['processor' => $processor])->output();

        $this->assertStringStartsWith('%PDF-', $responsabile);
        $this->assertStringStartsWith('%PDF-', $ads);
    }

    public function test_can_generate_supplier_due_diligence_documents_pdf(): void
    {
        $service = app(DocumentGeneratorService::class);
        $processor = new ExternalProcessor(['name' => 'Software Srl', 'processing_description' => 'Gestionale cloud']);
        $processor->setRelation('company', new Company(['name' => 'Acme S.r.l.']));

        foreach ([
            $service->generateQuestionarioDueDiligence($processor),
            $service->generateAutorizzazioneSubResponsabili($processor, ['general' => true]),
            $service->generateIstruzioniResponsabile($processor),
            $service->generateChecklistFornitore($processor),
        ] as $pdf) {
            $this->assertStringStartsWith('%PDF-', $pdf->output());
        }
    }

    public function test_nomina_include_firma_e_timbro_del_titolare_quando_caricata(): void
    {
        $company = Company::factory()->create(['name' => 'Acme S.r.l.']);
        $document = Document::create([
            'company_id' => $company->id,
            'documentable_type' => 'company',
            'documentable_id' => $company->id,
            'docnumber' => Company::SIGNATURE_DOCNUMBER,
            'name' => 'Firma e timbro del titolare',
            'status' => 'approved',
        ]);
        $path = tempnam(sys_get_temp_dir(), 'firma').'.png';
        file_put_contents($path, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg=='));
        $document->addMedia($path)->toMediaCollection('documents');

        $this->assertStringStartsWith('data:image/png;base64,', (string) $company->fresh()->signatureStampDataUri());

        $employee = new Employee(['first_name' => 'Mario', 'last_name' => 'Rossi']);
        $employee->setRelation('company', $company->fresh());

        $this->assertStringStartsWith('%PDF-', app(DocumentGeneratorService::class)->generateNominaIncaricato($employee)->output());
    }

    public function test_senza_firma_caricata_nessuna_immagine(): void
    {
        $this->assertNull((new Company(['name' => 'Acme S.r.l.']))->signatureStampDataUri());
    }

    public function test_pacchetto_fornitore_software_genera_i_documenti_a_b_c_d(): void
    {
        $service = app(DocumentGeneratorService::class);
        $processor = new ExternalProcessor(['name' => 'Software Srl', 'processing_description' => 'Gestionale cloud']);
        $processor->setRelation('company', new Company(['name' => 'Acme S.r.l.']));

        foreach ([
            $service->generateQuestionarioDueDiligence($processor, ['software' => true]),
            $service->generateNominaResponsabileEsterno($processor, ['software' => true]),
            $service->generateIstruzioniResponsabile($processor, ['software' => true]),
            $service->generateAutorizzazioneSubResponsabili($processor, ['software' => true]),
        ] as $pdf) {
            $this->assertStringStartsWith('%PDF-', $pdf->output());
        }

        $html = view('documents.software-nomina', [
            'company' => new Company(['name' => 'Acme S.r.l.']), 'processor' => $processor, 'date' => now(),
            'legalRepresentative' => 'Mario Rossi', 'softwareName' => 'Gestionale', 'contractRef' => 'contratto',
        ])->render();
        $this->assertStringContainsString('Art. 3 — Sub-responsabili', $html);
        $this->assertStringContainsString('Mario Rossi', $html);
    }

    public function test_fornitore_non_software_usa_i_template_generici(): void
    {
        $processor = new ExternalProcessor(['name' => 'Studio Bianchi', 'company_id' => 'x']);
        $processor->setRelation('company', new Company(['name' => 'Acme S.r.l.']));

        $this->assertFalse($processor->isSoftwareProvider());
        $this->assertStringStartsWith('%PDF-', app(DocumentGeneratorService::class)->generateQuestionarioDueDiligence($processor)->output());
    }
}
