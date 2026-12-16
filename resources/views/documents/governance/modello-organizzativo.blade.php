@extends('documents.layout')
@section('title', 'Modello organizzativo Data Protection - ' . $company->name)
@section('content')
<div class="doc-title-box">
    <div class="doc-title">Modello organizzativo e governance Data Protection</div>
    <div class="doc-subtitle">Ruoli e responsabilità - artt. 5 par. 2, 24, 28, 37-39 GDPR</div>
</div>
@include('documents.governance._intro')
<h2>1. Ambito e assetto della Società</h2>
<p>{{ $company->name }} svolge attività di procacciamento d'affari in forza del mandato conferito da {{ $principal->name }} (di seguito "Mandante"). La Società <strong>non ha lavoratori dipendenti</strong>: l'amministrazione è affidata all'Amministratore Unico e l'operatività è svolta <strong>interamente tramite {{ $outsourcer->name }}</strong> (di seguito "Società di servizio"), società del gruppo, che mette a disposizione personale, strumenti e organizzazione. Il presente modello tiene conto di questo assetto: le responsabilità restano in capo al Titolare, mentre l'esecuzione è affidata alla Società di servizio in qualità di responsabile del trattamento ai sensi dell'art. 28 GDPR.</p>
<h2>2. Ruoli e responsabilità</h2>
<table class="table-data">
    <tr><th style="width:24%">Ruolo</th><th style="width:26%">Soggetto</th><th>Compiti e responsabilità</th></tr>
    <tr><td>Titolare del trattamento</td><td>{{ $company->name }}, per il tramite dell'Amministratore Unico {{ $legalRepresentative }}</td><td>Definisce finalità e mezzi dei trattamenti propri; adotta e riesamina il presente modello, le policy e le procedure; nomina e istruisce i responsabili; approva il registro dei trattamenti; decide la notifica delle violazioni; risponde all'Autorità di controllo.</td></tr>
    <tr><td>Responsabile della protezione dei dati (DPO)</td><td>{{ $dpo }}</td><td>Informa e consiglia il Titolare; sorveglia l'osservanza del GDPR e delle procedure; fornisce pareri sulla DPIA; coopera con il Garante ed è punto di contatto per gli interessati (art. 39). Indipendente, riferisce direttamente all'Amministratore Unico.</td></tr>
    <tr><td>Responsabile del trattamento (art. 28)</td><td>{{ $outsourcer->name }}@if($outsourcer->vat_number), P.IVA {{ $outsourcer->vat_number }}@endif</td><td>Esegue per conto del Titolare le attività operative (gestione delle pratiche, comunicazioni, supporto amministrativo e IT); opera solo su istruzioni documentate; adotta le misure dell'art. 32; assiste il Titolare su diritti degli interessati, violazioni e DPIA; nomina sub-responsabili solo se autorizzata.</td></tr>
    <tr><td>Persone autorizzate (art. 29)</td><td>Personale della Società di servizio assegnato alle attività di {{ $company->name }}; Amministratore Unico</td><td>Trattano i dati nei limiti delle istruzioni ricevute (v. "Istruzioni alle persone autorizzate"); sono vincolate alla riservatezza; segnalano senza ritardo violazioni e richieste degli interessati.</td></tr>
    <tr><td>Referente privacy operativo</td><td>Referente designato dalla Società di servizio</td><td>Tiene aggiornati registro, elenco autorizzati e registro formazione; riceve le segnalazioni interne; istruisce le richieste degli interessati e le violazioni, d'intesa con il DPO.</td></tr>
    <tr><td>Mandante / Titolare committente</td><td>{{ $principal->name }}</td><td>Titolare dei dati dei clienti acquisiti tramite il mandato; impartisce istruzioni per le attività svolte per suo conto e riceve le segnalazioni previste dal mandato.</td></tr>
</table>
<h2>3. Flussi di governance</h2>
<ul>
    <li><strong>Riesame annuale:</strong> l'Amministratore Unico, con il DPO, riesamina registro, policy, elenco responsabili, registro violazioni e formazione, e ne verbalizza gli esiti.</li>
    <li><strong>Reporting:</strong> la Società di servizio riferisce al Titolare almeno ogni sei mesi su richieste degli interessati, incidenti, accessi e modifiche ai trattamenti; qualsiasi violazione è comunicata entro 24 ore.</li>
    <li><strong>Nuovi trattamenti e fornitori:</strong> nessun nuovo trattamento o responsabile è avviato senza aggiornamento del registro e valutazione preventiva (procedura "Valutazione dei responsabili").</li>
    <li><strong>Documentazione:</strong> la documentazione è conservata in formato elettronico nella cartella privacy della Società e resa disponibile al Mandante e all'Autorità su richiesta.</li>
</ul>
<h2>4. Documenti del sistema di gestione</h2>
<ol>
    <li>Registro delle attività di trattamento (art. 30)</li>
    <li>Policy sulle misure tecniche e organizzative (art. 32), conservazione e cancellazione</li>
    <li>Procedura di gestione delle violazioni dei dati (artt. 33-34)</li>
    <li>Procedura per l'esercizio dei diritti degli interessati (artt. 12-22)</li>
    <li>Procedura di valutazione di responsabili e sub-responsabili (art. 28)</li>
    <li>Istruzioni alle persone autorizzate (art. 29)</li>
    <li>Registro della formazione</li>
    <li>Informativa privacy (artt. 13-14)</li>
</ol>
@include('documents.governance._firma')
@endsection
