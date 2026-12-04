@extends('documents.layout')

@section('title', 'Nomina ad Amministratore di Sistema - ' . $employee->full_name)

@section('content')
<div class="doc-title-box">
    <div class="doc-title">Atto di Nomina ad Amministratore di Sistema</div>
    <div class="doc-subtitle">Provvedimento del Garante per la protezione dei dati personali del 27 novembre 2008 e s.m.i.</div>
</div>

<table class="table-data" style="margin-bottom: 18px;">
    <tr><th style="width: 25%;">Nominato:</th><td><strong>{{ $employee->full_name }}</strong></td></tr>
    @if($processor)
    <tr><th>Soggetto di appartenenza:</th><td>{{ $processor->name }}@if($processor->vat_number) (P.IVA {{ $processor->vat_number }})@endif</td></tr>
    @endif
    <tr><th>Titolare:</th><td>{{ $company->name }}@if($company->address), {{ $company->address }}@endif</td></tr>
    <tr><th>Data:</th><td>{{ $date->format('d/m/Y') }}</td></tr>
</table>

<p>
    <strong>{{ $company->name }}</strong>@if($legalRepresentative), in persona di {{ $legalRepresentative }},@endif in qualità di Titolare del trattamento, valutate l'esperienza, la capacità e l'affidabilità del soggetto indicato,
</p>

<div class="box-highlight" style="text-align: center; font-weight: bold; font-size: 11pt;">
    DESIGNA {{ strtoupper($employee->full_name) }}<br>QUALE AMMINISTRATORE DI SISTEMA
</div>

<h2>1. Ambito e funzioni attribuite</h2>
<p>
    Gestione e manutenzione dei sistemi informativi del Titolare: tenant Microsoft 365 (utenti, licenze, posta, SharePoint, MFA), server, backup e ripristino, postazioni di lavoro e inventario delle licenze. Il profilo di accesso è limitato a quanto necessario agli interventi richiesti.
</p>

<h2>2. Istruzioni</h2>
<ol>
    <li>Utilizzare credenziali nominative e protette con autenticazione a più fattori; non condividerle.</li>
    <li>Accedere ai contenuti dei dati solo se indispensabile all'intervento e per il tempo strettamente necessario.</li>
    <li>Non copiare né trasferire dati su supporti o sistemi diversi da quelli del Titolare.</li>
    <li>Applicare aggiornamenti di sicurezza e verificare periodicamente l'esito dei backup, segnalando le anomalie.</li>
    <li>Segnalare senza ritardo al Titolare ogni incidente o violazione dei dati.</li>
    <li>Mantenere la riservatezza anche dopo la cessazione dell'incarico.</li>
</ol>

<h2>3. Registrazione degli accessi e verifica</h2>
<p>
    Gli accessi logici degli amministratori di sistema sono registrati (access log) con caratteristiche di completezza, inalterabilità e possibilità di verifica dell'integrità, e conservati per almeno sei mesi. Il Titolare verifica annualmente l'operato dell'amministratore e ne tiene l'elenco aggiornato, disponibile per il Garante.
</p>

<table class="signatures-table">
    <tr>
        <td>
            <strong>Per il Titolare:</strong>
            @include('documents._firma-titolare')
            <div class="signature-line">{{ $company->name }}@if($legalRepresentative) &mdash; {{ $legalRepresentative }}@endif</div>
        </td>
        <td>
            <strong>Per accettazione:</strong>
            <div class="signature-line">{{ $employee->full_name }}</div>
        </td>
    </tr>
</table>
@endsection
