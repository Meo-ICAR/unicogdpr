@extends('documents.layout')

@section('title', 'Istruzioni documentate al responsabile - ' . $processor->name)

@section('content')
<div class="doc-title-box">
    <div class="doc-title">Istruzioni documentate al responsabile</div>
    <div class="doc-subtitle">Art. 28 par. 3 lett. a GDPR - allegato alla nomina</div>
</div>
<p>
    <strong>Titolare:</strong> {{ $company->name }}, P.IVA {{ $company->vat_number ?? 'N/D' }}@if($company->address), sede in {{ $company->address }}@endif<br>
    <strong>Fornitore:</strong> {{ $processor->name }}{{ filled($processor->vat_number) ? ', P.IVA/C.F. '.$processor->vat_number : '' }}@if($processor->address), sede in {{ $processor->address }}@endif<br>
    @if($processor->eu_representative)<strong>Rappresentante nell'Unione (art. 27 GDPR):</strong> {{ $processor->eu_representative }}<br>@endif
    <strong>Servizio:</strong> {{ $processor->processing_description ?? 'N/D' }}<br>
    <strong>Data:</strong> {{ $date->format('d/m/Y') }}
</p>
<h2>1. Descrizione del trattamento</h2>
<table style="width:100%; border-collapse:collapse;">
    <tr><td style="width:35%; border:1px solid #999; padding:4px;"><strong>Oggetto e natura</strong></td><td style="border:1px solid #999; padding:4px;">{{ $processor->processing_description ?? 'Servizio descritto nel contratto' }}</td></tr>
    <tr><td style="border:1px solid #999; padding:4px;"><strong>Finalità</strong></td><td style="border:1px solid #999; padding:4px;">Esclusivamente l'esecuzione del servizio per conto del Titolare.</td></tr>
    <tr><td style="border:1px solid #999; padding:4px;"><strong>Categorie di interessati</strong></td><td style="border:1px solid #999; padding:4px;">{{ $subjects }}</td></tr>
    <tr><td style="border:1px solid #999; padding:4px;"><strong>Categorie di dati</strong></td><td style="border:1px solid #999; padding:4px;">{{ $dataCategories }}</td></tr>
    <tr><td style="border:1px solid #999; padding:4px;"><strong>Durata</strong></td><td style="border:1px solid #999; padding:4px;">Per la durata del contratto{{ $processor->contract_date ? ' (in essere dal '.$processor->contract_date->format('d/m/Y').')' : '' }}.</td></tr>
</table>
<h2>2. Istruzioni</h2>
<ol>
    <li>Trattare i dati solo per le finalità indicate e su istruzione scritta del Titolare; segnalare subito istruzioni ritenute in violazione della normativa.</li>
    <li>Non copiare, estrarre o conservare dati fuori dai sistemi concordati; non usarli per addestrare modelli o per finalità proprie.</li>
    <li>Applicare misure di sicurezza adeguate (art. 32): controllo degli accessi con privilegio minimo, cifratura in transito e a riposo, registrazione degli accessi, backup e ripristino testati.</li>
    <li>Notificare al Titolare ogni violazione entro 24 ore dalla scoperta, all'indirizzo indicato dal Titolare, con le informazioni disponibili e aggiornamenti successivi.</li>
    <li>Inoltrare entro 3 giorni lavorativi le richieste degli interessati ricevute, senza rispondere direttamente.</li>
    <li>A fine servizio restituire o cancellare i dati, comprese le copie di backup entro i termini tecnici, e rilasciare dichiarazione scritta di avvenuta cancellazione.</li>
    <li>Consentire audit e verifiche con ragionevole preavviso e fornire le evidenze richieste (certificazioni, esiti di test, registro art. 30 par. 2).</li>
</ol>
<table class="signatures-table">
    <tr>
        <td><strong>Per il Titolare:</strong>@include('documents._firma-titolare')<div class="signature-line">{{ $company->name }}@if($legalRepresentative) &mdash; {{ $legalRepresentative }}@endif</div></td>
        <td><strong>Per accettazione, il Responsabile:</strong><div class="signature-line">{{ $processor->name }}</div></td>
    </tr>
</table>
@endsection
