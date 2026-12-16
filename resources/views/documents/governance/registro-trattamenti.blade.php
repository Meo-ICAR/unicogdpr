@extends('documents.layout')
@section('title', 'Registro delle attività di trattamento - ' . $company->name)
@section('content')
<div class="doc-title-box">
    <div class="doc-title">Registro delle attività di trattamento</div>
    <div class="doc-subtitle">Art. 30 GDPR - paragrafi 1 (titolare) e 2 (responsabile)</div>
</div>
@include('documents.governance._intro')
<p>Il registro è tenuto in forma elettronica e messo a disposizione dell'Autorità di controllo su richiesta. La Società non ha dipendenti; i trattamenti operativi sono eseguiti dalla Società di servizio {{ $outsourcer->name }}, responsabile ai sensi dell'art. 28 GDPR.</p>
@foreach($activities as $a)
<h2>{{ $a->code }} &mdash; {{ $a->name }}</h2>
<table class="table-data">
    <tr><td style="width:28%"><strong>Ruolo della Società</strong></td><td>{{ $a->role === 'processor' ? 'Responsabile del trattamento per conto di '.($a->clientController->name ?? 'Mandante').' (art. 30 par. 2)' : 'Titolare del trattamento (art. 30 par. 1)' }}</td></tr>
    <tr><td><strong>Finalità</strong></td><td>{{ $a->purposes }}</td></tr>
    <tr><td><strong>Base giuridica</strong></td><td>{{ $a->legal_basis }}</td></tr>
    <tr><td><strong>Categorie di interessati e di dati</strong></td><td>{{ $a->data_subject_categories }}</td></tr>
    <tr><td><strong>Destinatari</strong></td><td>{{ $a->recipients }}</td></tr>
    <tr><td><strong>Trasferimenti extra SEE</strong></td><td>{{ $a->has_third_country_transfers ? $a->third_countries_details : 'Nessuno' }}</td></tr>
    <tr><td><strong>Termini di conservazione</strong></td><td>{{ $a->retention_policy }}</td></tr>
    <tr><td><strong>Misure di sicurezza</strong></td><td>Come da Policy sulle misure tecniche e organizzative (controllo accessi, cifratura, backup, log, riservatezza del personale).</td></tr>
</table>
@endforeach
<h2>Responsabili e fornitori coinvolti</h2>
<table class="table-data">
    <tr><th>Soggetto</th><th>Ruolo</th><th>Servizio</th></tr>
    @foreach($processors as $p)
    <tr><td>{{ $p->name }}</td><td>Responsabile del trattamento (art. 28)</td><td>{{ $p->processing_description }}</td></tr>
    @endforeach
</table>
<p><strong>Contitolari / Titolare committente:</strong> {{ $principal->name }} (per i dati dei clienti acquisiti tramite il mandato).<br><strong>DPO:</strong> {{ $dpo }}.</p>
@include('documents.governance._firma')
@endsection
