@extends('documents.layout')

@section('title', 'Nomina a Responsabile del Trattamento (Art. 28 GDPR) - ' . $processor->name)

@section('content')
<div class="doc-title-box">
    <div class="doc-title">Atto di Nomina a Responsabile del Trattamento</div>
    <div class="doc-subtitle">Art. 28 Regolamento UE 2016/679 (GDPR)</div>
</div>

<p><strong>TRA</strong></p>
<p>
    <strong>{{ $company->name }}</strong>, P.IVA {{ $company->vat_number ?? 'N/D' }}@if($company->address), con sede in {{ $company->address }}@endif@if($legalRepresentative), in persona del legale rappresentante {{ $legalRepresentative }}@endif
    (di seguito il <em>"Titolare"</em>)
</p>
<p><strong>E</strong></p>
<p>
    <strong>{{ $processor->name }}</strong>{{ filled($processor->vat_number) ? ', P.IVA/C.F. '.$processor->vat_number : '' }}@if($processor->address), con sede in {{ $processor->address }}@endif@if($processor->eu_representative), con Rappresentante nell'Unione Europea designato ai sensi dell'art. 27 GDPR: {{ $processor->eu_representative }}@endif
    (di seguito il <em>"Responsabile"</em>)
</p>

<div class="box-highlight">
    <strong>Oggetto dell'incarico:</strong> {{ $servicesDescription }}<br>
    @if($processor->contract_date)
    <strong>Contratto di riferimento:</strong> del {{ $processor->contract_date->format('d/m/Y') }}<br>
    @endif
    <strong>Data della nomina:</strong> {{ $date->format('d/m/Y') }}
</div>

<p>
    Il Titolare, ritenendo che il Responsabile presenti garanzie sufficienti per mettere in atto misure tecniche e organizzative adeguate, lo <strong>NOMINA RESPONSABILE DEL TRATTAMENTO</strong> ai sensi dell'art. 28 GDPR per i trattamenti connessi al contratto sopra indicato.
</p>

@if(!empty($roleProfiles))
<h2>1. Ambito personalizzato per funzione</h2>
<ul>
    @foreach($roleProfiles as $profile)
    <li><strong>{{ $profile['titolo'] }}</strong> &mdash; {{ $profile['ambito'] }} <em>{{ $profile['istruzioni'] }}</em></li>
    @endforeach
</ul>
@else
<h2>1. Ambito del trattamento</h2>
<p>Il Responsabile tratta i dati personali strettamente necessari all'esecuzione dell'incarico, per la sua durata, relativi a clienti, collaboratori, dipendenti e fornitori del Titolare.</p>
@endif

<h2>2. Obblighi del Responsabile</h2>
<ol>
    <li>Trattare i dati solo su istruzione documentata del Titolare, anche per i trasferimenti verso Paesi terzi.</li>
    <li>Garantire che le persone autorizzate al trattamento siano vincolate alla riservatezza.</li>
    <li>Adottare le misure di sicurezza dell'art. 32 GDPR, proporzionate ai rischi.</li>
    <li>Non ricorrere ad altri responsabili senza autorizzazione scritta del Titolare, imponendo loro i medesimi obblighi.</li>
    <li>Assistere il Titolare nel dare seguito alle richieste degli interessati e negli adempimenti degli artt. 32-36 GDPR.</li>
    <li>Informare senza ingiustificato ritardo, e comunque entro 24 ore, il Titolare di ogni violazione dei dati personali.</li>
    <li>Al termine dell'incarico, a scelta del Titolare, cancellare o restituire tutti i dati e le copie, rilasciando dichiarazione scritta.</li>
    <li>Mettere a disposizione del Titolare le informazioni per dimostrare il rispetto degli obblighi e consentire verifiche e audit.</li>
    <li>Tenere il registro delle attività di trattamento svolte per conto del Titolare (art. 30, par. 2).</li>
</ol>

<h2>3. Durata</h2>
<p>La nomina è efficace dalla data indicata e per tutta la durata del rapporto contrattuale. Non comporta ulteriori compensi rispetto a quanto previsto dal contratto.</p>

<table class="signatures-table">
    <tr>
        <td>
            <strong>Per il Titolare:</strong>
            @include('documents._firma-titolare')
            <div class="signature-line">{{ $company->name }}@if($legalRepresentative) &mdash; {{ $legalRepresentative }}@endif</div>
        </td>
        <td>
            <strong>Per accettazione, il Responsabile:</strong>
            <div class="signature-line">{{ $processor->name }}</div>
        </td>
    </tr>
</table>
@endsection
