@extends('documents.layout')
@section('title', 'Procedura di valutazione dei responsabili - ' . $company->name)
@section('content')
<div class="doc-title-box">
    <div class="doc-title">Procedura di valutazione di responsabili e sub-responsabili</div>
    <div class="doc-subtitle">Scelta e sorveglianza dei fornitori - art. 28 GDPR</div>
</div>
@include('documents.governance._intro')
<h2>1. Principio</h2>
<p>La Società affida trattamenti di dati personali solo a soggetti che presentano garanzie sufficienti di adottare misure tecniche e organizzative adeguate (art. 28 par. 1). La valutazione è <strong>preventiva</strong> all'affidamento e <strong>periodica</strong> durante il rapporto. Si applica alla Società di servizio {{ $outsourcer->name }} e a ogni altro fornitore che tratti dati per conto della Società.</p>
<h2>2. Valutazione preventiva</h2>
<ol>
    <li><strong>Censimento:</strong> il fornitore è iscritto nel registro dei fornitori con servizio, dati trattati e luogo del trattamento.</li>
    <li><strong>Questionario di due diligence privacy</strong> compilato dal fornitore: organizzazione e referente privacy, misure di sicurezza, certificazioni (ISO/IEC 27001, 27701), gestione delle violazioni, formazione del personale, sub-responsabili, trasferimenti extra SEE, continuità operativa.</li>
    <li><strong>Verifiche:</strong> controllo di precedenti rilevanti (sanzioni, incidenti), dei sub-responsabili e dell'ubicazione dei dati; per trasferimenti extra SEE, decisione di adeguatezza o garanzie (SCC) con valutazione d'impatto.</li>
    <li><strong>Esito motivato</strong> (idoneo / idoneo con prescrizioni / non idoneo) firmato dal Titolare, con il parere del DPO nei casi a rischio più elevato.</li>
    <li><strong>Nomina scritta</strong> a responsabile con contenuti dell'art. 28 par. 3 e istruzioni documentate; elenco dei sub-responsabili autorizzati.</li>
</ol>
<h2>3. Sorveglianza periodica</h2>
<table class="table-data">
    <tr><th style="width:30%">Controllo</th><th>Frequenza</th></tr>
    <tr><td>Aggiornamento del questionario e delle certificazioni</td><td>Annuale</td></tr>
    <tr><td>Rassegna di incidenti, richieste degli interessati e modifiche ai sub-responsabili</td><td>Semestrale (relazione della Società di servizio)</td></tr>
    <tr><td>Verifica (audit documentale o in loco) per fornitori critici</td><td>Almeno ogni 24 mesi o dopo un incidente</td></tr>
    <tr><td>Verifica della formazione del personale autorizzato</td><td>Annuale</td></tr>
    <tr><td>Verifica della cancellazione o restituzione dei dati a fine servizio</td><td>A chiusura del rapporto (dichiarazione scritta)</td></tr>
</table>
<h2>4. Sub-responsabili</h2>
<p>Il responsabile può ricorrere a sub-responsabili solo con autorizzazione scritta del Titolare, imponendo loro gli stessi obblighi e rispondendone. Ogni modifica è comunicata con preavviso di almeno 30 giorni; il Titolare può opporsi.</p>
<h2>5. Responsabili in essere</h2>
<table class="table-data">
    <tr><th>Fornitore</th><th>Servizio</th><th>Accordo art. 28</th><th>Ultima valutazione</th></tr>
    @foreach($processors as $p)
    <tr><td>{{ $p->name }}</td><td>{{ $p->processing_description }}</td><td>{{ $p->has_dpa_signed ? 'Sottoscritto' : 'In corso di sottoscrizione' }}</td><td>{{ $date->format('d/m/Y') }}</td></tr>
    @endforeach
</table>
@include('documents.governance._firma')
@endsection
