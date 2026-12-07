@extends('documents.layout')

@section('title', 'Autorizzazione ai sub-responsabili - ' . $processor->name)

@section('content')
<div class="doc-title-box">
    <div class="doc-title">Autorizzazione ai sub-responsabili</div>
    <div class="doc-subtitle">Art. 28 par. 2 e 4 GDPR</div>
</div>
<p>
    <strong>Titolare:</strong> {{ $company->name }}, P.IVA {{ $company->vat_number ?? 'N/D' }}@if($company->address), sede in {{ $company->address }}@endif<br>
    <strong>Fornitore:</strong> {{ $processor->name }}{{ filled($processor->vat_number) ? ', P.IVA/C.F. '.$processor->vat_number : '' }}@if($processor->address), sede in {{ $processor->address }}@endif<br>
    @if($processor->eu_representative)<strong>Rappresentante nell'Unione (art. 27 GDPR):</strong> {{ $processor->eu_representative }}<br>@endif
    <strong>Servizio:</strong> {{ $processor->processing_description ?? 'N/D' }}<br>
    <strong>Data:</strong> {{ $date->format('d/m/Y') }}
</p>
<p>Il Titolare, ai sensi dell'art. 28 par. 2 GDPR, <strong>{{ $general ? 'concede al Fornitore un\'autorizzazione generale scritta' : 'autorizza specificamente' }}</strong> il ricorso ai sub-responsabili indicati di seguito per l'esecuzione del servizio.</p>
<h2>1. Sub-responsabili</h2>
<table style="width:100%; border-collapse:collapse;">
    <tr><th style="border:1px solid #999; padding:4px;">Sub-responsabile</th><th style="border:1px solid #999; padding:4px;">Servizio / trattamento</th><th style="border:1px solid #999; padding:4px;">Sede dei dati</th></tr>
    @foreach(($subProcessors ?? []) as $sub)
    <tr><td style="border:1px solid #999; padding:6px;">{{ $sub['name'] }}</td><td style="border:1px solid #999; padding:6px;">{{ $sub['service'] }}</td><td style="border:1px solid #999; padding:6px;">{{ $sub['location'] }}</td></tr>
    @endforeach
    @foreach(range(1, max(0, 4 - count($subProcessors ?? []))) as $row)
    <tr><td style="border:1px solid #999; padding:10px;">&nbsp;</td><td style="border:1px solid #999;">&nbsp;</td><td style="border:1px solid #999;">&nbsp;</td></tr>
    @endforeach
</table>
@if($processor->sub_processors_list_url)
<p>Elenco aggiornato pubblicato dal Fornitore: {{ $processor->sub_processors_list_url }}</p>
@endif
<h2>2. Condizioni</h2>
<ol>
    <li>Il Fornitore impone a ciascun sub-responsabile, per contratto, gli stessi obblighi in materia di protezione dei dati previsti dalla nomina a responsabile e ne risponde verso il Titolare.</li>
    <li>@if($general)Il Fornitore comunica al Titolare ogni aggiunta o sostituzione con almeno 30 giorni di preavviso; entro tale termine il Titolare può opporsi per iscritto con motivazione. In caso di opposizione motivata non risolta le parti possono recedere dal servizio interessato.@else Ogni ulteriore sub-responsabile richiede una nuova autorizzazione scritta preventiva del Titolare.@endif</li>
    <li>I trasferimenti di dati verso Paesi extra SEE sono ammessi solo con decisione di adeguatezza, adesione al Data Privacy Framework o clausole contrattuali standard con valutazione del trasferimento.</li>
</ol>
<table class="signatures-table">
    <tr>
        <td><strong>Per il Titolare:</strong>@include('documents._firma-titolare')<div class="signature-line">{{ $company->name }}@if($legalRepresentative) &mdash; {{ $legalRepresentative }}@endif</div></td>
        <td><strong>Per presa visione, il Fornitore:</strong><div class="signature-line">{{ $processor->name }}</div></td>
    </tr>
</table>
@endsection
