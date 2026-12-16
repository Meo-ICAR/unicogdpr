@extends('documents.layout')
@section('title', 'Istruzioni alle persone autorizzate - ' . $company->name)
@section('content')
<div class="doc-title-box">
    <div class="doc-title">Istruzioni alle persone autorizzate al trattamento</div>
    <div class="doc-subtitle">Lettera di designazione e istruzioni - artt. 29 e 32 par. 4 GDPR</div>
</div>
@include('documents.governance._intro')
<p><strong>Destinatari:</strong> l'Amministratore Unico e le persone fisiche della Società di servizio {{ $outsourcer->name }} (dipendenti e collaboratori) che trattano dati personali per conto di {{ $company->name }}. {{ $company->name }} non ha propri dipendenti: le persone sono designate tramite la Società di servizio, che ne risponde come responsabile ai sensi dell'art. 28 GDPR e le nomina per iscritto con le presenti istruzioni, all'atto dell'assegnazione alle attività.</p>
<h2>1. Designazione</h2>
<p>Le persone assegnate alle attività di {{ $company->name }} sono designate "persone autorizzate al trattamento" per i soli dati e le operazioni necessari ai compiti loro affidati (gestione delle pratiche del mandato, amministrazione, comunicazioni con clienti e fornitori). L'elenco aggiornato dei designati è tenuto dal referente privacy della Società di servizio e messo a disposizione del Titolare.</p>
<h2>2. Istruzioni</h2>
<ol>
    <li>Trattare i dati solo per le finalità del mandato e dei compiti assegnati, rispettando principi di liceità, correttezza, minimizzazione ed esattezza; niente utilizzi per scopi propri o di terzi.</li>
    <li>Accedere solo ai dati strettamente necessari e solo con le credenziali personali; non condividerle né annotarle; usare l'autenticazione a più fattori ove prevista.</li>
    <li>Non estrarre, copiare o trasmettere dati verso dispositivi, caselle o servizi non autorizzati; non salvare dati su supporti personali.</li>
    <li>Verificare il destinatario prima di ogni invio; non inviare dati particolari o documenti di identità senza protezione; trasmettere per canali approvati.</li>
    <li>Bloccare lo schermo quando ci si allontana; custodire i documenti cartacei in luoghi chiusi e distruggerli quando non servono più.</li>
    <li>Non comunicare a terzi informazioni sui clienti o sul mandato, salvo le comunicazioni previste; l'obbligo di riservatezza continua anche dopo la fine dell'incarico.</li>
    <li>Segnalare <strong>subito (entro 24 ore)</strong> a {{ $company->email }} ogni sospetta violazione, smarrimento di dispositivi, email errata o accesso anomalo.</li>
    <li>Inoltrare <strong>entro 1 giorno lavorativo</strong> al referente privacy le richieste degli interessati, senza rispondere direttamente.</li>
    <li>Rispettare le istruzioni del Mandante {{ $principal->name }} per le attività svolte per suo conto, comprese le regole su consenso, registro delle opposizioni e conservazione.</li>
    <li>Partecipare alla formazione in materia di protezione dei dati (iniziale e periodica).</li>
</ol>
<h2>3. Responsabilità</h2>
<p>L'inosservanza delle istruzioni può comportare provvedimenti disciplinari e responsabilità civile, amministrativa e penale. Le istruzioni restano valide fino a revoca o modifica scritta.</p>
<table class="signatures-table">
    <tr>
        <td><strong>Il Titolare:</strong>@include('documents._firma-titolare')<div class="signature-line">{{ $company->name }} &mdash; {{ $legalRepresentative }}</div></td>
        <td><strong>Per presa visione, la persona autorizzata</strong><div class="signature-line">Nome e cognome, firma, data</div></td>
    </tr>
</table>
@endsection
