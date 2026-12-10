@extends('documents.layout')

@section('title', 'Documento A - Questionario di due diligence privacy e sicurezza ICT - ' . $processor->name)

@section('content')
@php
    $blank = '________________';
    $cell = 'border:1px solid #999; padding:4px; vertical-align:top;';
    $sections = [
        'A.1 — Governance, Organizzazione e Continuità Operativa' => [
            ['1.1', 'Sedi operative e ubicazione datacenter', "Indicare la sede legale, le eventuali sedi operative da cui viene prestata assistenza tecnica/sviluppo e l'esatta ubicazione geografica dei datacenter primari e secondari (regione cloud e Paese).", '[Compilare a cura del Fornitore]'],
            ['1.2', 'DPO / Referente Privacy e Sicurezza', 'Indicare nominativo, qualifica, recapito telefonico, email ordinaria e PEC del DPO (art. 37 GDPR), ove designato, o del Referente Privacy / CISO aziendale.', '[Compilare a cura del Fornitore]'],
            ['1.3', 'Continuità operativa, Backup e SLA', 'Il servizio supporta processi essenziali di istruttoria creditizia. Indicare: (a) uptime garantito (SLA %); (b) RTO (Recovery Time Objective); (c) RPO (Recovery Point Objective); (d) frequenza dei backup automatici e dei test di ripristino / Disaster Recovery.', '[Compilare e allegare estratto SLA / Piano DR]'],
            ['1.4', 'Polizza assicurativa Cyber Risk / RC Professionale', 'Indicare compagnia assicurativa, numero polizza, scadenza, massimale annuo e copertura specifica per violazioni di dati personali (data breach) e incidenti informatici.', '[Compilare e allegare attestazione polizza]'],
        ],
        'A.2 — Misure Tecniche, Architettura Cloud e Sicurezza' => [
            ['2.1', 'Certificazioni di sicurezza (Fornitore e Cloud Provider)', 'Indicare le certificazioni possedute direttamente dal Fornitore e/o dal provider infrastrutturale IaaS/PaaS (es. ISO/IEC 27001, ISO/IEC 27017, ISO/IEC 27018, SOC 2 Type II), ente certificatore e scadenza (allegare copia dei certificati).', '[Compilare e allegare certificati validi]'],
            ['2.2', 'Architettura multi-tenant e segregazione dati', 'Descrivere come i dati del Titolare sono isolati logicamente o fisicamente rispetto a quelli di altri clienti della piattaforma (es. database dedicato, schema isolato, tenant ID con row-level security).', "[Descrivere l'architettura di isolamento]"],
            ['2.3', 'Cifratura in transito e a riposo', 'Specificare protocolli e algoritmi utilizzati per la cifratura delle comunicazioni (es. TLS 1.2/1.3) e dei dati memorizzati su database, file storage documentale e backup (es. AES-256), nonché le modalità di gestione delle chiavi.', '[Compilare a cura del Fornitore]'],
            ['2.4', 'Controllo accessi, MFA e segregazione rete OAM', "Confermare il supporto nativo all'autenticazione a più fattori (MFA) per tutti gli utenti, la gestione granulare dei ruoli/permessi (RBAC) per segregare la visibilità delle pratiche tra i collaboratori OAM e le policy di complessità/blocco password.", '[Confermare MFA, RBAC e policy credenziali]'],
            ['2.5', 'Audit trail e registrazioni di accesso applicative', "Descrivere quali eventi applicativi vengono registrati (login, visualizzazione fascicoli, download documenti, modifiche, esportazioni), il periodo di conservazione dei log e le garanzie di integrità/inalterabilità degli stessi.", '[Compilare a cura del Fornitore]'],
            ['2.6', 'Amministratori di Sistema (Provv. Garante 27/11/2008)', 'Confermare che il personale tecnico con privilegi amministrativi (inclusi eventuali interventi di assistenza remota sui dati) è formalmente designato, istruito e sottoposto a registrazione inalterabile degli accessi (access log conservati per almeno 6 mesi).', '[Confermare adempimento Provv. 27/11/2008]'],
            ['2.7', 'Vulnerability Assessment e Penetration Test', "Indicare data dell'ultimo VA/PT effettuato da soggetto terzo indipendente sull'applicazione/infrastruttura, esito sintetico e stato di risoluzione di eventuali vulnerabilità critiche o alte (allegare executive summary).", '[Indicare data, esito e allegare summary]'],
            ['2.8', 'Moduli di Intelligenza Artificiale / OCR / Automazione', "Il software integra funzionalità di AI, OCR intelligente, machine learning o LLM? In caso affermativo, indicare fornitore del modello, localizzazione dei server di elaborazione e garantire contrattualmente che i dati e i documenti del Titolare non siano mai utilizzati per l'addestramento (training) dei modelli.", '[Compilare e dichiarare clausola no-training]'],
        ],
        'A.3 — Ciclo di Vita dei Dati, Sub-responsabili e Incidenti' => [
            ['3.1', 'Data Retention, Dati Particolari (Art. 9) e Diritti Interessati', 'Descrivere le funzionalità native del CRM per: (a) proteggere documenti contenenti dati particolari (es. certificati di stipendio, polizze vita/salute nelle cessioni del quinto); (b) applicare regole di conservazione/cancellazione selettiva per scadenza termini (es. lead non convertiti vs. pratiche liquidate); (c) estrarre rapidamente tutti i dati di un singolo interessato (art. 15 GDPR).', '[Descrivere funzioni di retention ed estrazione]'],
            ['3.2', 'Elenco Sub-responsabili (Art. 28, par. 2 e 4 GDPR)', "Indicare tutti i sub-fornitori coinvolti nell'erogazione del servizio (hosting IaaS, backup, invio email/SMS, firma elettronica, modelli AI, supporto tecnico), specificando servizio svolto e sede geografica (riportare anche nel Documento D).", '[Elencare sub-fornitori e allegare Doc. D]'],
            ['3.3', 'Trasferimenti dati verso Paesi fuori dal SEE', 'I dati sono conservati, replicati o accessibili (anche da remoto per manutenzione/assistenza) da Paesi extra-SEE? In caso affermativo, indicare Paese e strumento di garanzia ex Capo V GDPR (Decisione di adeguatezza, EU-US DPF, SCC + TIA).', '[Indicare assenza extra-SEE o garanzie Capo V]'],
            ['3.4', 'Gestione Data Breach e storico incidenti', 'Descrivere la procedura di rilevazione e notifica delle violazioni al Titolare entro 24 ore dalla scoperta, indicare il contatto diretto del team di sicurezza e dichiarare se negli ultimi 24 mesi si sono verificati data breach su dati di clienti.', '[Compilare e allegare procedura incidenti]'],
            ['3.5', 'Portabilità, Export e Cancellazione a fine contratto', "Indicare i formati aperti e strutturati disponibili per l'esportazione integrale delle anagrafiche, delle pratiche e dei documenti allegati (es. CSV/JSON + PDF), gli eventuali costi e i tempi tecnici garantiti per la cancellazione definitiva da produzione e backup.", '[Indicare formati, costi e tempi cancellazione]'],
        ],
    ];
    $allegati = [
        ['Estratto SLA, piano di continuità operativa e disaster recovery (RTO / RPO)', '1.3'],
        ['Attestazione polizza Cyber Risk / RC professionale (compagnia, numero, massimale)', '1.4'],
        ['Certificati di sicurezza del Fornitore e/o del Cloud Provider (ISO 27001, 27017, 27018, SOC 2)', '2.1'],
        ['Nota tecnica architetturale: segregazione multi-tenant, cifratura, MFA, RBAC e audit log', '2.2 – 2.5'],
        ['Attestazione nomina Amministratori di Sistema e registrazione access log (Provv. 27/11/2008)', '2.6'],
        ["Executive summary dell'ultimo Vulnerability Assessment / Penetration Test di terza parte", '2.7'],
        ['(Se presenti moduli AI) Scheda tecnica fornitori modelli AI e dichiarazione di no-training', '2.8'],
        ['Guida operativa su data retention, cancellazione selettiva ed estrazione dati interessato', '3.1'],
        ['Documento D compilato: elenco completo dei sub-responsabili autorizzati', '3.2'],
        ['(Se presenti trasferimenti extra-SEE) SCC con TIA oppure prova di adesione al EU-US DPF', '3.3'],
        ['Procedura di gestione dei data breach (notifica entro 24 ore) e contatti team sicurezza', '3.4'],
        ['Specifiche su formati di esportazione a fine contratto e tempi di cancellazione definitiva', '3.5'],
    ];
@endphp
<div class="doc-title-box">
    <div class="doc-title">Documento A — Questionario di due diligence privacy e sicurezza ICT</div>
    <div class="doc-subtitle">Valutazione preventiva del fornitore software CRM / SaaS (Art. 28, par. 1 GDPR){{ ($company->is_oam_registered ?? true) ? ' — Ambito Mediazione Creditizia' : '' }}</div>
</div>
<div class="box-highlight">
    <strong>Ordine procedurale obbligatorio (art. 28, par. 1 GDPR):</strong> (1) il Fornitore compila, sottoscrive e restituisce il presente Documento A corredato dalle evidenze tecniche richieste; (2) il DPO e il Titolare valutano l'idoneità delle garanzie tecniche e organizzative offerte; (3) solo ad esito positivo (o con prescrizioni accettate) si procede alla sottoscrizione congiunta del Documento B (Atto di Nomina a Responsabile del Trattamento), del Documento C (Istruzioni Documentate) e del Documento D (Elenco Sub-responsabili), preliminarmente all'attivazione del servizio e al caricamento di dati personali.
</div>
<table style="width:100%; border-collapse:collapse; margin-top:10px;">
    <tr><td style="width:28%; {{ $cell }}"><strong>Titolare del Trattamento</strong></td><td style="{{ $cell }}">{{ $company->name }}, P.IVA {{ $company->vat_number ?: $blank }}@if($company->address), sede legale in {{ $company->address }}@endif</td></tr>
    <tr><td style="{{ $cell }}"><strong>Società Fornitrice (Responsabile)</strong></td><td style="{{ $cell }}">{{ $processor->name }}{{ filled($processor->vat_number) ? ', P.IVA / C.F. '.$processor->vat_number : '' }}, sede legale: {{ $processor->address ?: $blank }}@if ($processor->legal_representative), legale rappresentante: {{ $processor->legal_representative }}@endif</td></tr>
    @if ($processor->dpo_contact)
    <tr><td style="{{ $cell }}"><strong>DPO / referente privacy del Responsabile</strong></td><td style="{{ $cell }}">{{ $processor->dpo_contact }}</td></tr>
    @endif
    <tr><td style="{{ $cell }}"><strong>Software / Servizio oggetto di valutazione</strong></td><td style="{{ $cell }}">{{ $softwareName }}</td></tr>
    <tr><td style="{{ $cell }}"><strong>Riferimento Offerta / Contratto</strong></td><td style="{{ $cell }}">{{ $contractRef }}</td></tr>
    <tr><td style="{{ $cell }}"><strong>Data invio / Scadenza restituzione</strong></td><td style="{{ $cell }}">Invio: {{ $date->format('d/m/Y') }} — Restituzione entro: ____/____/________</td></tr>
</table>
<p>Il Fornitore è tenuto a rispondere in modo puntuale e verificabile a tutti i quesiti seguenti, allegando la documentazione probatoria indicata. Dichiarazioni generiche, incomplete o prive delle evidenze richieste comportano la sospensione dell'iter di contrattualizzazione.</p>

@foreach($sections as $title => $rows)
<h2>Sezione {{ $title }}</h2>
<table style="width:100%; border-collapse:collapse;">
    <tr><th style="width:56%; {{ $cell }} text-align:left;">Requisito / Quesito</th><th style="{{ $cell }} text-align:left;">Risposta del Fornitore ed Evidenze Allegate</th></tr>
    @foreach($rows as [$n, $label, $text, $hint])
    <tr style="page-break-inside: avoid;">
        <td style="{{ $cell }}"><strong>{{ $n }} {{ $label }}</strong><br>{{ $text }}</td>
        <td style="{{ $cell }} color:#6b7280;"><em>{{ $hint }}</em></td>
    </tr>
    @endforeach
</table>
@endforeach

<h2>Sezione A.4 — Riepilogo Evidenze Documentali Attese</h2>
<p>Il Fornitore allega la documentazione indicata e barra la casella corrispondente. Le voci condizionate (extra-SEE, AI) si allegano solo se pertinenti al servizio offerto.</p>
<table style="width:100%; border-collapse:collapse;">
    <tr><th style="width:6%; {{ $cell }}">N.</th><th style="{{ $cell }} text-align:left;">Documento / Evidenza Probatoria Richiesta</th><th style="width:14%; {{ $cell }}">Quesito</th><th style="width:12%; {{ $cell }}">Allegato</th></tr>
    @foreach($allegati as [$doc, $ref])
    <tr style="page-break-inside: avoid;"><td style="{{ $cell }} text-align:center;">{{ $loop->iteration }}</td><td style="{{ $cell }}">{{ $doc }}</td><td style="{{ $cell }} text-align:center;">{{ $ref }}</td><td style="{{ $cell }} text-align:center;">[&nbsp;&nbsp;]</td></tr>
    @endforeach
</table>

<div style="page-break-before: always;">
<h2>Sezione A.5 — Dichiarazione di Veridicità ed Esito Valutazione Preventiva</h2>
<table class="signatures-table" style="page-break-inside: avoid;">
    <tr>
        <td>
            <strong>Dichiarazione di veridicità a cura del Fornitore</strong><br>
            Il sottoscritto ______________________ (nome, cognome e qualifica), in qualità di legale rappresentante / procuratore munito dei necessari poteri della Società Fornitrice, consapevole delle responsabilità derivanti da dichiarazioni non veritiere, attesta la completezza ed esattezza delle informazioni rese nel presente questionario e negli allegati tecnici.<br>
            Luogo e Data: ______________, ____/____/________
            <div class="signature-line">Timbro e firma del Legale Rappresentante del Fornitore</div>
        </td>
        <td>
            <strong>Esito verifica preventiva DPO / Titolare</strong><br>
            Valutazione garanzie ex art. 28, par. 1 GDPR:<br>
            [&nbsp;&nbsp;] Idoneo &nbsp; [&nbsp;&nbsp;] Idoneo con prescrizioni &nbsp; [&nbsp;&nbsp;] Non idoneo<br>
            Eventuali prescrizioni / condizioni per la contrattualizzazione:<br>
            ______________________________<br>
            Data valutazione: ____/____/________<br>
            @include('documents._firma-titolare')
            <div class="signature-line">Firma del DPO / Referente Privacy del Titolare</div>
        </td>
    </tr>
</table>
</div>
@endsection
