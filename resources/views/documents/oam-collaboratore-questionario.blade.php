@extends('documents.layout')

@section('title', 'Documento A - Questionario di due diligence privacy (collaboratore OAM) - ' . $processor->name)

@section('content')
@php
    $blank = '________________';
    $sections = [
        '1. Organizzazione Operativa, Punti Operativi e Personale Interno' => [
            ['1.1', 'Indicare se l\'attività di promozione e raccolta pratiche viene svolta presso un punto operativo/ufficio aperto al pubblico oppure in mobilità/domicilio professionale.'],
            ['1.2', 'Qualora il Collaboratore si avvalga di dipendenti o addetti amministrativi/di segreteria interni, confermare che tali soggetti sono stati formalmente designati per iscritto quali persone autorizzate al trattamento (art. 29 GDPR), formati e vincolati alla riservatezza, fermo restando il divieto assoluto di sub-mandato o cessione di clientela a terzi non autorizzati dal Titolare.'],
            ['1.3', 'Confermare che il Collaboratore non utilizza CRM esterni, fogli Excel paralleli o database autonomi non autorizzati dal Titolare per archiviare anagrafiche di clienti o lead assegnati.'],
        ],
        '2. Sicurezza dei Dispositivi, Archivi Cartacei e Canali Autorizzati (Art. 32 GDPR)' => [
            ['2.1', 'Descrivere le misure di sicurezza adottate su PC, notebook, tablet e smartphone utilizzati per lavorare le pratiche (password/biometria complessa, crittografia del disco/dispositivo, antivirus aggiornato, blocco schermo automatico, autenticazione 2FA/MFA per l\'accesso al gestionale e alla casella di posta aziendale nominativa).'],
            ['2.2', 'Confermare la disponibilità presso l\'ufficio / domicilio professionale di armadi o cassettiere chiusi a chiave per la custodia temporanea dei fascicoli cartacei originali (contratti, copie documenti d\'identità, buste paga, questionari sanitari CPI) prima dell\'invio alla sede del Titolare.'],
            ['2.3', 'Confermare che la trasmissione dei documenti istruttori dei clienti verso il Back-Office avviene esclusivamente tramite caricamento diretto sul gestionale ovvero tramite la casella di posta elettronica aziendale nominativa, evitando l\'invio di documenti reddituali o sanitari su email personali o chat non protette (es. WhatsApp personale).'],
        ],
        '3. Gestione Consensi, Lead Assegnati e Segnalazione Incidenti (Data Breach)' => [
            ['3.1', 'Confermare la consegna sistematica all\'interessato dell\'Informativa Privacy del Titolare (artt. 13 e 14 GDPR) al primo contatto o prima della raccolta dei documenti istruttori, nonché la raccolta puntuale dei consensi privacy sottoscritti dal cliente (inclusi eventuali consensi per polizze CPI) e la cancellazione entro 3 mesi dei lead non convertiti.'],
            ['3.2', 'Confermare l\'impegno a notificare immediatamente — ed entro e non oltre 24 ore dalla scoperta — al Titolare e al DPO qualsiasi smarrimento o furto di dispositivi, fascicoli cartacei, documenti d\'identità o compromissione delle credenziali del gestionale o della casella aziendale.'],
        ],
    ];
@endphp
<div class="doc-title-box">
    <div class="doc-title">Documento A — Questionario di due diligence privacy e sicurezza operativa (Collaboratori rete OAM)</div>
    <div class="doc-subtitle">Verifica delle garanzie tecniche e organizzative ai sensi dell'Art. 28, par. 1 e Art. 32 Reg. (UE) 2016/679 per gli iscritti all'Elenco OAM</div>
</div>
<p>
    <strong>Preponente / Titolare del Trattamento:</strong> {{ $company->name }}, sede legale in {{ $company->address ?: $blank }}, C.F. e P.IVA {{ $company->vat_number ?: $blank }}@if($company->pec), PEC {{ $company->pec }}@endif, iscritta all'Elenco dei Mediatori Creditizi tenuto dall'OAM, Email DPO: {{ $company->email_referee ?: $blank }}, in persona del Legale Rappresentante {{ $legalRepresentative ?: $blank }}<br>
    <strong>Collaboratore OAM / Responsabile:</strong> {{ $processor->name }}, con domicilio/sede in {{ $processor->address ?: $blank }}{{ filled($processor->vat_number) ? ', C.F. / P.IVA '.$processor->vat_number : '' }}, iscritto nella Sezione Collaboratori dell'Elenco tenuto dall'OAM al n. {{ $blank }}@if($processor->pec), PEC {{ $processor->pec }}@endif
</p>
<p><strong>Istruzioni per la compilazione:</strong> Il Collaboratore compila integralmente le sezioni seguenti e restituisce il questionario sottoscritto, allegando le evidenze richieste ai fini della valutazione preventiva ex art. 28, par. 1 GDPR.</p>
@foreach($sections as $title => $rows)
<h2>{{ $title }}</h2>
<table style="width:100%; border-collapse:collapse;">
    <tr><th style="width:50%; border:1px solid #999; padding:4px; text-align:left;">Requisito / Quesito</th><th style="border:1px solid #999; padding:4px; text-align:left;">Risposta del Collaboratore OAM ed Evidenze</th></tr>
    @foreach($rows as [$n, $q])
    <tr><td style="border:1px solid #999; padding:4px;"><strong>{{ $n }}</strong> {{ $q }}</td><td style="border:1px solid #999; padding:4px; height:48px;">&nbsp;</td></tr>
    @endforeach
</table>
@endforeach
<h2>4. Dichiarazione di Veridicità e Sottoscrizione</h2>
<table class="signatures-table" style="page-break-inside: avoid;">
    <tr>
        <td><strong>Compilazione a cura del Collaboratore OAM</strong><br>Il Collaboratore OAM: {{ $processor->name }}<br>N. Iscrizione OAM: {{ $blank }}<br>Luogo e Data: ____________, ____/____/________<div class="signature-line">Timbro e firma del Collaboratore OAM</div></td>
        <td><strong>Presa d'atto a cura del Titolare del Trattamento</strong><br>Società: {{ $company->name }}<br>Il Legale Rappresentante: {{ $legalRepresentative ?: $blank }}<br>Esito verifica DPO ({{ $company->email_referee ?: $blank }}): Idoneo / Idoneo con prescrizioni<br>@include('documents._firma-titolare')<div class="signature-line">Timbro e firma del Titolare / DPO</div></td>
    </tr>
</table>
@endsection
