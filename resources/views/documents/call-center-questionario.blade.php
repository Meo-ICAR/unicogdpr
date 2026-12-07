@extends('documents.layout')

@section('title', 'Documento A - Questionario di due diligence privacy (call center) - ' . $processor->name)

@section('content')
@php
    $blank = '________________';
    $sections = [
        '1. Organizzazione, Governance e Sedi Operative' => [
            ['1.1', 'Indicare tutte le sedi operative da cui vengono effettuate le chiamate (e specificare se è ammesso il lavoro agile / da remoto).'],
            ['1.2', 'Nominativo e contatti del Referente Privacy o DPO designato dal Fornitore.'],
            ['1.3', 'Elenco nominativo degli operatori assegnati alla commessa del Titolare e conferma dell\'avvenuta designazione scritta ad autorizzati al trattamento ex art. 29 GDPR (distinguendo gli operatori iscritti OAM per attività di promozione da quelli di sola presa appuntamenti).'],
            ['1.4', 'Modalità e frequenza della formazione obbligatoria erogata al personale su GDPR, telemarketing e prescrizioni del Garante Privacy / Registro Pubblico delle Opposizioni (RPO).'],
        ],
        '2. Infrastruttura Telefonica, CRM e Sicurezza Informatica (Art. 32 GDPR)' => [
            ['2.1', 'Gli operatori operano esclusivamente su CRM/dialer messi a disposizione o autorizzati dal Titolare oppure utilizzano sistemi proprietari del Call Center? Indicare denominazione software e ubicazione dei server (SEE / Extra-SEE).'],
            ['2.2', 'Misure tecniche adottate per impedire agli operatori di scaricare, copiare, fotografare o esportare localmente le liste anagrafiche/lead (es. blocco porte USB, disabilitazione export CSV, screen watermark).'],
            ['2.3', 'Gestione delle credenziali: utenze nominative individuali, politica password, autenticazione a più fattori (MFA) e registrazione dei log di accesso e di chiamata.'],
            ['2.4', 'Viene effettuata registrazione delle telefonate? In caso affermativo, indicare base giuridica/informativa resa, tempi di conservazione, cifratura e soggetti abilitati all\'ascolto.'],
            ['2.5', 'Sicurezza delle postazioni di lavoro (antivirus/EDR, firewall, cifratura dischi, blocco automatico sessione) e misure di sicurezza fisica dei locali (controllo accessi, allarmi, divieto uso smartphone personali in sala).'],
        ],
        '3. Gestione Consensi, Opposizioni (Opt-out) e Sub-responsabili' => [
            ['3.1', 'Procedura operativa per l\'informativa breve orale durante la chiamata e gestione immediata delle richieste di opposizione / cancellazione (black-list interna e sincronizzazione con il Titolare).'],
            ['3.2', 'Utilizzo di numerazioni telefoniche iscritte al ROC (Registro Operatori di Comunicazione) e richiamabili dall\'utente (CLI identificabile). Indicare le numerazioni dedicate alla commessa.'],
            ['3.3', 'Eventuali sub-fornitori coinvolti (es. provider VoIP/SIP trunk, cloud, manutenzione IT), relativa sede e garanzie GDPR adottate.'],
            ['3.4', 'Procedura interna di incident response e canale dedicato per garantire la notifica di eventuali Data Breach al Titolare entro 24 ore dalla scoperta.'],
            ['3.5', 'Eventuali violazioni dei dati personali, sanzioni o ispezioni ricevute negli ultimi 24 mesi; eventuale copertura assicurativa Cyber Risk.'],
        ],
    ];
@endphp
<div class="doc-title-box">
    <div class="doc-title">Documento A — Questionario di due diligence privacy fornitore</div>
    <div class="doc-subtitle">Verifica delle garanzie sufficienti ex Art. 28, par. 1 GDPR — Servizi di Call Center Outbound / Presa Appuntamenti OAM</div>
</div>
<p>
    <strong>Titolare del Trattamento:</strong> {{ $company->name }}, sede legale in {{ $company->address ?: $blank }}, C.F. e P.IVA {{ $company->vat_number ?: $blank }}@if($company->pec), PEC {{ $company->pec }}@endif, in persona del Legale Rappresentante {{ $legalRepresentative ?: $blank }}<br>
    <strong>Fornitore / Responsabile:</strong> {{ $processor->name }}, sede legale in {{ $processor->address ?: $blank }}{{ filled($processor->vat_number) ? ', C.F. e P.IVA '.$processor->vat_number : '' }}@if($processor->pec), PEC {{ $processor->pec }}@endif, in persona del Legale Rappresentante {{ $processor->legal_representative ?: $blank }}<br>
    <strong>Servizio oggetto di valutazione:</strong> Servizio di Call Center outbound e presa appuntamenti con i collaboratori/agenti iscritti OAM del Titolare, assistenza clienti e back office operativo ({{ $contractRef }})
</p>
<p><strong>Istruzioni per la compilazione:</strong> Il Fornitore compila integralmente le sezioni seguenti e restituisce il questionario sottoscritto dal Legale Rappresentante, allegando le evidenze documentali richieste ai fini della valutazione preventiva ex art. 28, par. 1 GDPR.</p>
@foreach($sections as $title => $rows)
<h2>{{ $title }}</h2>
<table style="width:100%; border-collapse:collapse;">
    <tr><th style="width:50%; border:1px solid #999; padding:4px; text-align:left;">Requisito / Quesito</th><th style="border:1px solid #999; padding:4px; text-align:left;">Risposta del Fornitore ed Evidenze Allegate</th></tr>
    @foreach($rows as [$n, $q])
    <tr><td style="border:1px solid #999; padding:4px;"><strong>{{ $n }}</strong> {{ $q }}</td><td style="border:1px solid #999; padding:4px; height:48px;">&nbsp;</td></tr>
    @endforeach
</table>
@endforeach
<h2>4. Dichiarazione di Veridicità e Sottoscrizione</h2>
<table class="signatures-table" style="page-break-inside: avoid;">
    <tr>
        <td><strong>Compilazione a cura del Fornitore (Responsabile)</strong><br>Società: {{ $processor->name }}<br>Compilato da: {{ $processor->legal_representative ?: $blank }}<br>Data: ____/____/________<div class="signature-line">Timbro e firma del Legale Rappresentante</div></td>
        <td><strong>Presa d'atto a cura del Titolare del Trattamento</strong><br>Società: {{ $company->name }}<br>Il Legale Rappresentante: {{ $legalRepresentative ?: $blank }}<br>Esito verifica DPO: Idoneo / Idoneo con prescrizioni<br>@include('documents._firma-titolare')<div class="signature-line">Timbro e firma del Titolare / Referente Privacy</div></td>
    </tr>
</table>
@endsection
