<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Document;
use App\Models\Employee;
use App\Models\ExternalProcessor;
use App\Models\SoftwareApplication;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Nomine privacy di una società, consumate da unicooam per inviarle a dipendenti, collaboratori e fornitori e seguirne la firma
 * nello scadenziario. Non invia nulla: espone l'elenco, il PDF e riceve la copia firmata.
 */
class NomineApiController extends Controller
{
    /** Tipi documento delle nomine: incaricato (art. 29), responsabile esterno (art. 28), amministratore di sistema. */
    public const NOMINE_TYPE_IDS = [20 => 'incaricato', 21 => 'responsabile', 22 => 'amministratore_sistema'];

    /** Documenti da allegare alla nomina dei fornitori (cyber sicurezza e sub-responsabili). */
    private const ALLEGATI_FORNITORE = ['Istruzioni al responsabile', 'Questionario due diligence', 'Autorizzazione sub-responsabili'];

    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate(['partita_iva' => ['required', 'string', 'max:20']]);
        $vat = preg_replace('/\D+/', '', $validated['partita_iva']);
        $company = Company::query()->get(['id', 'vat_number'])
            ->first(fn (Company $c): bool => preg_replace('/\D+/', '', (string) $c->vat_number) === $vat);

        abort_if($company === null, 404, 'Società non trovata.');

        $nomine = Document::query()
            ->where('company_id', $company->id)
            ->whereIn('document_type_id', array_keys(self::NOMINE_TYPE_IDS))
            ->where('name', 'like', 'Nomina%')
            ->whereIn('documentable_type', ['employee', 'external_processor'])
            ->with('documentable')
            ->orderBy('name')
            ->get();

        return response()->json(['data' => $nomine->map(fn (Document $nomina): array => $this->present($nomina))->values()]);
    }

    public function pdf(Document $document): BinaryFileResponse
    {
        $path = $this->pdfPath($document);

        abort_if($path === null, 404);

        return response()->file($path, ['Content-Type' => 'application/pdf']);
    }

    public function firmata(Request $request, Document $document): JsonResponse
    {
        abort_unless(array_key_exists((int) $document->document_type_id, self::NOMINE_TYPE_IDS), 404);

        $request->validate(['file' => ['required', 'file', 'mimes:pdf', 'max:10240']]);

        $document->addMediaFromRequest('file')->toMediaCollection('firmato', 'documenti');
        $document->update(['status' => 'approved', 'is_signed' => true, 'signed_at' => now()]);

        return response()->json(['data' => $this->present($document->fresh())]);
    }

    /** @return array<string, mixed> */
    private function present(Document $nomina): array
    {
        $subject = $nomina->documentable;
        $isProcessor = $subject instanceof ExternalProcessor;

        return [
            'id' => $nomina->id,
            'tipo' => self::NOMINE_TYPE_IDS[(int) $nomina->document_type_id] ?? null,
            'nome' => $nomina->name,
            'stato' => $nomina->status,
            'firmata' => (bool) $nomina->is_signed,
            'soggetto' => [
                'tipo' => $isProcessor ? 'fornitore' : 'persona',
                'id' => $nomina->documentable_id,
                'nome' => $subject instanceof Employee ? $subject->full_name : $subject?->name,
                'email' => $subject?->email,
                'pec' => $isProcessor ? $subject->pec : null,
            ],
            'pdf_url' => $this->pdfPath($nomina) ? route('api.nomine.pdf', $nomina) : null,
            'fornitore_software' => $isProcessor && $this->isSoftwareProvider($subject),
            'allegati' => $isProcessor && $this->isSoftwareProvider($subject) ? $this->allegati($nomina) : [],
        ];
    }

    /** @return list<array{nome: string, pdf_url: string}> */
    private function allegati(Document $nomina): array
    {
        return Document::query()
            ->where('company_id', $nomina->company_id)
            ->where('documentable_type', 'external_processor')
            ->where('documentable_id', $nomina->documentable_id)
            ->where(function ($query): void {
                foreach (self::ALLEGATI_FORNITORE as $label) {
                    $query->orWhere('name', 'like', "{$label}%");
                }
            })
            ->get()
            ->filter(fn (Document $allegato): bool => $this->pdfPath($allegato) !== null)
            ->map(fn (Document $allegato): array => ['nome' => $allegato->name, 'pdf_url' => route('api.nomine.pdf', $allegato)])
            ->values()
            ->all();
    }

    /**
     * Un fornitore è software se la società ha un'applicazione censita (software_applications) con quel produttore come provider.
     */
    private function isSoftwareProvider(ExternalProcessor $processor): bool
    {
        $name = $this->normalizeProvider($processor->name);

        return SoftwareApplication::query()
            ->where('company_id', $processor->company_id)
            ->pluck('provider_name')
            ->contains(fn (?string $provider): bool => $name !== '' && $this->normalizeProvider((string) $provider) === $name);
    }

    private function normalizeProvider(string $name): string
    {
        $name = preg_replace('/\([^)]*\)/', ' ', mb_strtolower($name));
        $name = preg_replace('/\b(s\.?r\.?l\.?s?|s\.?p\.?a\.?|s\.?a\.?s\.?|inc|llc|ltd|corporation|the)\b\.?/u', ' ', (string) $name);

        return (string) preg_replace('/[^a-z0-9]+/', '', (string) $name);
    }

    private function pdfPath(Document $document): ?string
    {
        $path = $document->metadata['local_path'] ?? null;

        return is_string($path) && is_file($path) ? $path : null;
    }
}
