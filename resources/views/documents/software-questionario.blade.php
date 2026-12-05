@extends('documents.layout')

@section('title', 'Documento A - Questionario di due diligence privacy e sicurezza ICT - ' . $processor->name)

@section('content')
@php
    $sections = [
        'A.1 — Governance, Organizzazione e Continuità Operativa' => [
            ['1.1', 'Sedi operative e di erogazione', "Indicare la sede legale, le eventuali sedi operative da cui viene prestata assistenza tecnica e l'esatta ubicazione geografica dei datacenter primari e secondari."],
            ['1.2', 'DPO / Referente Privacy e Sicurezza', 'Indicare nominativo, qualifica, recapito telefonico, email ordinaria e PEC del DPO (art. 37 GDPR) o del Referente Privacy/CISO aziendale.'],
            ['1.3', 'Continuità operativa e SLA', "Il servizio supporta processi essenziali di istruttoria/gestione clienti del mediatore creditizio. Indicare: (a) uptime garantito (SLA %); (b) RTO (Recovery Time Objective); (c) RPO (Recovery Point Objective); (d) frequenza di test del piano di Disaster Recovery."],
            ['1.4', 'Polizza assicurativa Cyber Risk / RC Professionale', 'Indicare compagnia assicurativa, numero polizza, massimale annuo e copertura specifica per violazioni dati / incidenti informatici.'],
        ],
        'A.2 — Misure Tecniche, Architettura Cloud e Sicurezza' => [
            ['2.1', 'Certificazioni di sicurezza', 'Indicare le certificazioni possedute dal Fornitore e/o dal provider infrastrutturale (es. ISO/IEC 27001, ISO/IEC 27017, ISO/IEC 27018, SOC 2 Type II), ente certificatore e data di scadenza (allegare copia dei certificati).'],
            ['2.2', 'Architettura multi-tenant e segregazione dati', "Descrivere come i dati di {$company->name} sono isolati logicamente o fisicamente rispetto a quelli di altri clienti della piattaforma (es. database dedicato, schema isolato, tenant ID con row-level security)."],
            ['2.3', 'Cifratura in transito e a riposo', 'Specificare protocolli e algoritmi utilizzati per la cifratura delle comunicazioni (es. TLS 1.2/1.3) e dei dati memorizzati su database, file storage e backup (es. AES-256), nonché le modalità di gestione delle chiavi.'],
            ['2.4', 'Controllo accessi e Autenticazione (MFA / RBAC)', "Confermare il supporto nativo all'autenticazione a più fattori (MFA) per tutti gli utenti, la gestione granulare dei ruoli/permessi (RBAC) per segregare la rete collaboratori OAM e le policy di complessità/rotazione password."],
            ['2.5', 'Audit trail e registrazioni di accesso', 'Descrivere quali eventi vengono registrati (login, visualizzazione fascicoli, download documenti, modifiche, esportazioni), il periodo di conservazione dei log e le garanzie di inalterabilità degli stessi.'],
            ['2.6', 'Amministratori di Sistema (Provv. Garante 27/11/2008)', 'Confermare che il personale tecnico con privilegi amministrativi è formalmente designato, formato e sottoposto a registrazione inalterabile degli accessi (access log conservati per almeno 6 mesi).'],
            ['2.7', 'Vulnerability Assessment e Penetration Test', "Indicare data dell'ultimo VA/PT effettuato da soggetto terzo indipendente sull'applicazione/infrastruttura, esito sintetico e stato di risoluzione di eventuali vulnerabilità critiche/alte (allegare executive summary)."],
            ['2.8', 'Moduli di Intelligenza Artificiale / Automazione', 'Il software integra funzionalità di AI, OCR intelligente, machine learning o LLM? In caso affermativo, indicare fornitore del modello, localizzazione dei server e garantire che i dati del Titolare non siano mai usati per addestramento (training).'],
        ],
        'A.3 — Sub-responsabili, Trasferimenti Extra-SEE e Gestione Incidenti' => [
            ['3.1', 'Elenco Sub-responsabili', "Indicare tutti i sub-fornitori coinvolti nell'erogazione del servizio (hosting IaaS, backup, invio email/SMS, firma elettronica, supporto), specificando servizio e sede geografica (riportare anche nel Documento D)."],
            ['3.2', 'Trasferimenti dati verso Paesi fuori dal SEE', 'I dati sono conservati, replicati o accessibili (anche per assistenza/manutenzione) da Paesi extra-SEE? Indicare Paese e strumento di garanzia ex Capo V GDPR (Decisione di adeguatezza, EU-US DPF, SCC + TIA).'],
            ['3.3', 'Gestione Data Breach e storico incidenti', 'Descrivere la procedura di rilevazione e notifica delle violazioni entro 24 ore, indicare il contatto diretto del team di sicurezza e dichiarare se negli ultimi 24 mesi si sono verificati data breach su dati di clienti.'],
            ['3.4', 'Portabilità, Export e Cancellazione a fine contratto', "Indicare i formati aperti e strutturati disponibili per l'esportazione integrale dei dati e dei documenti allegati (es. CSV/JSON + PDF), i costi eventuali e i tempi tecnici garantiti per la cancellazione definitiva da produzione e backup."],
        ],
    ];
@endphp
<div class="doc-title-box">
    <div class="doc-title">Documento A — Questionario di due diligence privacy e sicurezza ICT</div>
    <div class="doc-subtitle">Valutazione preventiva del fornitore software (SaaS / cloud) — Art. 28, par. 1 GDPR</div>
</div>
<div class="box-highlight">
    <strong>Ordine procedurale obbligatorio (art. 28, par. 1 GDPR):</strong> (1) il Fornitore compila, firma e restituisce il Documento A corredato dalle evidenze tecniche richieste; (2) il DPO e il Titolare valutano l'idoneità delle garanzie tecniche e organizzative; (3) solo ad esito positivo si procede alla sottoscrizione congiunta del Documento B (Atto di Nomina), del Documento C (Istruzioni Documentate) e del Documento D (Elenco Sub-responsabili), contestualmente o preliminarmente all'attivazione del servizio.
</div>
@include('documents._software-parti')
<p><strong>Data invio questionario:</strong> {{ $date->format('d/m/Y') }}@if($company->email) &mdash; <strong>Contatto privacy:</strong> {{ $company->pec ?: $company->email }}@endif</p>
<p>Il Fornitore è tenuto a rispondere puntualmente a tutti i quesiti seguenti, allegando la documentazione probatoria indicata. Dichiarazioni incomplete o non documentate comportano la sospensione dell'iter di contrattualizzazione.</p>
@foreach($sections as $title => $rows)
<h2>Sezione {{ $title }}</h2>
<table style="width:100%; border-collapse:collapse;">
    <tr><th style="width:52%; border:1px solid #999; padding:4px; text-align:left;">Requisito / Quesito</th><th style="border:1px solid #999; padding:4px; text-align:left;">Risposta del Fornitore ed Evidenze Allegate</th></tr>
    @foreach($rows as [$n, $label, $text])
    <tr style="page-break-inside: avoid;">
        <td style="border:1px solid #999; padding:4px;"><strong>{{ $n }} {{ $label }}:</strong> {{ $text }}</td>
        <td style="border:1px solid #999; padding:4px;">&nbsp;</td>
    </tr>
    @endforeach
</table>
@endforeach
@php
    $allegati = [
        ['Certificati di sicurezza (ISO/IEC 27001, 27017, 27018, SOC 2 Type II)', '2.1'],
        ['Executive summary dell\'ultimo Vulnerability Assessment / Penetration Test di terza parte', '2.7'],
        ['Polizza cyber risk / RC professionale (compagnia, numero, massimale)', '1.4'],
        ['Piano di continuità operativa e disaster recovery, con SLA, RTO e RPO', '1.3'],
        ['Descrizione dell\'architettura: segregazione dei dati, cifratura, MFA e RBAC', '2.2, 2.3, 2.4'],
        ['Procedura di gestione dei data breach (notifica entro 24 ore) e contatto del team di sicurezza', '3.3'],
        ['Designazione degli amministratori di sistema e registrazione degli accessi', '2.6'],
        ['Documento D compilato: elenco dei sub-responsabili', '3.1'],
        ['Se i dati escono dal SEE: SCC con TIA oppure prova di adesione al DPF', '3.2'],
        ['Se il software ha funzioni di AI: dichiarazione che i dati non sono usati per l\'addestramento', '2.8'],
        ['Formati e tempi di esportazione e cancellazione dei dati', '3.4'],
    ];
@endphp
<h2>Allegati attesi</h2>
<p>Il Fornitore allega la documentazione indicata e spunta la casella corrispondente. Le voci condizionate (extra-SEE, AI) si allegano solo se pertinenti.</p>
<table style="width:100%; border-collapse:collapse; page-break-inside: avoid;">
    <tr><th style="width:6%; border:1px solid #999; padding:4px;">N.</th><th style="border:1px solid #999; padding:4px; text-align:left;">Documento</th><th style="width:14%; border:1px solid #999; padding:4px;">Quesito</th><th style="width:12%; border:1px solid #999; padding:4px;">Allegato</th></tr>
    @foreach($allegati as [$doc, $ref])
    <tr><td style="border:1px solid #999; padding:4px; text-align:center;">{{ $loop->iteration }}</td><td style="border:1px solid #999; padding:4px;">{{ $doc }}</td><td style="border:1px solid #999; padding:4px; text-align:center;">{{ $ref }}</td><td style="border:1px solid #999; padding:4px; text-align:center;">[&nbsp;&nbsp;]</td></tr>
    @endforeach
</table>
<table class="signatures-table" style="page-break-inside: avoid;">
    <tr>
        <td>
            <strong>Dichiarazione di veridicità a cura del Fornitore</strong><br>
            Il sottoscritto ______________________ (nome, cognome e qualifica), in qualità di legale rappresentante / soggetto munito di poteri di {{ $processor->name }}, attesta la veridicità delle informazioni rese.<br>
            Data: ____/____/________<div class="signature-line">Timbro e firma</div>
        </td>
        <td>
            <strong>Esito verifica preventiva DPO — {{ $company->name }}</strong><br>
            Esito valutazione garanzie ex art. 28, par. 1 GDPR:<br>
            [&nbsp;&nbsp;] Idoneo &nbsp; [&nbsp;&nbsp;] Idoneo con prescrizioni &nbsp; [&nbsp;&nbsp;] Non idoneo<br>
            Data: ____/____/________<br>@include('documents._firma-titolare')<div class="signature-line">Firma DPO</div>
        </td>
    </tr>
</table>
@endsection
