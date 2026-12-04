<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Document;
use App\Models\Employee;
use App\Models\ExternalProcessor;
use App\Models\SoftwareApplication;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NomineApiTest extends TestCase
{
    use DatabaseTransactions;

    private function nomina(Company $company, string $path, int $typeId = 20, string $name = 'Nomina Incaricato — Mario Rossi'): Document
    {
        $employee = Employee::create(['company_id' => $company->id, 'first_name' => 'Mario', 'last_name' => 'Rossi', 'email' => 'mario@example.test']);

        return Document::create([
            'company_id' => $company->id, 'documentable_type' => 'employee', 'documentable_id' => $employee->id,
            'document_type_id' => $typeId, 'name' => $name, 'status' => 'pending', 'metadata' => ['local_path' => $path],
        ]);
    }

    private function pdf(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'nomina').'.pdf';
        file_put_contents($path, '%PDF-1.4 test');

        return $path;
    }

    public function test_senza_chiave_configurata_il_servizio_e_spento(): void
    {
        config(['services.nomine.api_key' => null]);

        $this->getJson('/api/nomine?partita_iva=1')->assertStatus(503);
    }

    public function test_chiave_errata_e_rifiutata(): void
    {
        config(['services.nomine.api_key' => 'segreta']);

        $this->getJson('/api/nomine?partita_iva=1', ['X-Api-Key' => 'sbagliata'])->assertStatus(401);
    }

    public function test_elenco_nomine_della_societa_con_destinatario_e_pdf(): void
    {
        config(['services.nomine.api_key' => 'segreta']);
        $company = Company::factory()->create(['vat_number' => '10282211001']);
        $nomina = $this->nomina($company, $this->pdf());

        $response = $this->getJson('/api/nomine?partita_iva=IT 10282211001', ['X-Api-Key' => 'segreta'])->assertOk();

        $response->assertJsonPath('data.0.id', $nomina->id)
            ->assertJsonPath('data.0.tipo', 'incaricato')
            ->assertJsonPath('data.0.soggetto.email', 'mario@example.test')
            ->assertJsonPath('data.0.firmata', false);
        $this->assertNotNull($response->json('data.0.pdf_url'));
    }

    public function test_nomine_di_altre_societa_non_compaiono(): void
    {
        config(['services.nomine.api_key' => 'segreta']);
        $this->nomina(Company::factory()->create(['vat_number' => '99999999999']), $this->pdf());
        Company::factory()->create(['vat_number' => '10282211001']);

        $this->getJson('/api/nomine?partita_iva=10282211001', ['X-Api-Key' => 'segreta'])->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_pdf_della_nomina_si_scarica(): void
    {
        config(['services.nomine.api_key' => 'segreta']);
        $nomina = $this->nomina(Company::factory()->create(), $this->pdf());

        $this->get("/api/nomine/{$nomina->id}/pdf", ['X-Api-Key' => 'segreta'])->assertOk()->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_i_fornitori_software_ricevono_gli_allegati(): void
    {
        config(['services.nomine.api_key' => 'segreta']);
        $company = Company::factory()->create(['vat_number' => '10282211001']);
        $processor = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'SOFTWARE S.R.L.', 'email' => 'sw@example.test']);
        SoftwareApplication::create(['company_id' => $company->id, 'name' => 'Gestionale', 'provider_name' => 'Software Srl']);
        foreach ([[21, 'Nomina Responsabile Art. 28 — SOFTWARE S.R.L.'], [0, 'Questionario due diligence — SOFTWARE S.R.L.']] as [$type, $name]) {
            Document::create([
                'company_id' => $company->id, 'documentable_type' => 'external_processor', 'documentable_id' => $processor->id,
                'document_type_id' => $type ?: 21, 'name' => $name, 'status' => 'pending', 'metadata' => ['local_path' => $this->pdf()],
            ]);
        }

        $this->getJson('/api/nomine?partita_iva=10282211001', ['X-Api-Key' => 'segreta'])->assertOk()
            ->assertJsonPath('data.0.soggetto.tipo', 'fornitore')
            ->assertJsonPath('data.0.fornitore_software', true)
            ->assertJsonPath('data.0.allegati.0.nome', 'Questionario due diligence — SOFTWARE S.R.L.');
    }

    public function test_i_fornitori_non_software_non_hanno_allegati(): void
    {
        config(['services.nomine.api_key' => 'segreta']);
        $company = Company::factory()->create(['vat_number' => '10282211001']);
        $processor = ExternalProcessor::create(['company_id' => $company->id, 'name' => 'STUDIO LEGALE', 'email' => 'sl@example.test']);
        foreach (['Nomina Responsabile Art. 28 — STUDIO LEGALE', 'Questionario due diligence — STUDIO LEGALE'] as $name) {
            Document::create([
                'company_id' => $company->id, 'documentable_type' => 'external_processor', 'documentable_id' => $processor->id,
                'document_type_id' => 21, 'name' => $name, 'status' => 'pending', 'metadata' => ['local_path' => $this->pdf()],
            ]);
        }

        $this->getJson('/api/nomine?partita_iva=10282211001', ['X-Api-Key' => 'segreta'])->assertOk()
            ->assertJsonPath('data.0.fornitore_software', false)
            ->assertJsonCount(0, 'data.0.allegati');
    }

    public function test_la_copia_firmata_segna_la_nomina_come_approvata(): void
    {
        config(['services.nomine.api_key' => 'segreta']);
        Storage::fake('documenti');
        $nomina = $this->nomina(Company::factory()->create(), $this->pdf());

        $this->postJson("/api/nomine/{$nomina->id}/firmata", ['file' => UploadedFile::fake()->create('firmata.pdf', 20, 'application/pdf')], ['X-Api-Key' => 'segreta'])
            ->assertOk()->assertJsonPath('data.firmata', true)->assertJsonPath('data.stato', 'approved');

        $this->assertNotNull($nomina->fresh()->getFirstMedia('firmato'));
    }
}
