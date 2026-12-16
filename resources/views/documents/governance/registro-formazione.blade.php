@extends('documents.layout')
@section('title', 'Registro della formazione Data Protection - ' . $company->name)
@section('content')
<div class="doc-title-box">
    <div class="doc-title">Registro della formazione in materia di Data Protection</div>
    <div class="doc-subtitle">Piano formativo e registrazione delle sessioni - artt. 29, 32 par. 4 e 39 par. 1 lett. b GDPR</div>
</div>
@include('documents.governance._intro')
<h2>1. Piano formativo</h2>
<p>La formazione riguarda l'Amministratore Unico e le persone della Società di servizio {{ $outsourcer->name }} che trattano dati per {{ $company->name }}. Il personale è formato all'assegnazione e poi con cadenza <strong>almeno annuale</strong>; la formazione è erogata o verificata dalla Società di servizio e dal DPO, e la partecipazione è registrata qui.</p>
<table class="table-data">
    <tr><th>Corso</th><th>Destinatari</th><th>Contenuti</th><th>Durata</th><th>Periodicità</th></tr>
    <tr><td>Principi del GDPR e diritti degli interessati</td><td>Tutti</td><td>Principi, basi giuridiche, diritti e procedura interna, istruzioni alle persone autorizzate</td><td>2 ore</td><td>Ingresso + annuale</td></tr>
    <tr><td>Sicurezza delle informazioni</td><td>Tutti</td><td>Password, MFA, phishing, gestione dei dispositivi e della posta, clean desk</td><td>1 ora</td><td>Ingresso + annuale</td></tr>
    <tr><td>Gestione delle violazioni</td><td>Tutti; approfondimento per referente</td><td>Riconoscere e segnalare un data breach, tempi (24/72 ore)</td><td>1 ora</td><td>Annuale</td></tr>
    <tr><td>Trattamento dei dati per il mandato</td><td>Personale che tratta le pratiche</td><td>Istruzioni del Mandante {{ $principal->name }}, consenso, opposizioni, conservazione</td><td>1 ora</td><td>All'avvio e a ogni modifica del mandato</td></tr>
</table>
<h2>2. Registro delle sessioni</h2>
<table class="table-data">
    <tr><th>Data</th><th>Corso</th><th>Formatore / ente</th><th>Ore</th><th>Partecipante</th><th>Ruolo</th><th>Firma / esito</th></tr>
    @for($i = 0; $i < 12; $i++)
    <tr><td>&nbsp;<br>&nbsp;</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
    @endfor
</table>
<p>Il registro è aggiornato dal referente privacy e controllato dal Titolare in occasione del riesame annuale; gli attestati sono conservati nella cartella privacy della Società.</p>
@include('documents.governance._firma')
@endsection
