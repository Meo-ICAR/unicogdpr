@extends('documents.layout')

@section('title', 'Documento C - Istruzioni documentate al Responsabile (software SaaS) - ' . $processor->name)

@section('content')
@php
    $blank = '________________';
    $cell = 'border:1px solid #999; padding:4px; vertical-align:top;';
    $perimetro = [
        ['Oggetto e natura del trattamento', "Erogazione in modalità Cloud / SaaS della piattaforma software {$softwareName} e relativi servizi accessori di hosting, manutenzione evolutiva/correttiva, backup, sicurezza e assistenza tecnica per la gestione operativa e ".(($company->is_oam_registered ?? true) ? "l'istruttoria delle pratiche di mediazione creditizia" : 'delle attività del Titolare')."."],
        ['Finalità del trattamento', "Esclusivamente l'esecuzione delle prestazioni contrattuali per conto del Titolare. È tassativamente vietato qualsiasi utilizzo dei dati del Titolare per finalità proprie del Fornitore, profilazione commerciale, analisi statistiche non anonimizzate o addestramento (training) di modelli e algoritmi di Intelligenza Artificiale."],
        ['Categorie di interessati', ['Clienti richiedenti finanziamento, coobbligati, garanti e terzi datori di ipoteca;', 'Potenziali clienti (prospect / lead) interessati a prodotti creditizi o assicurativi accessori;', 'Collaboratori della rete distributiva iscritti OAM, dipendenti e operatori autorizzati del Titolare;', 'Referenti di banche, intermediari finanziari, compagnie assicurative e fornitori convenzionati.']],
        ['Categorie di dati personali trattati', ['<strong>Dati comuni:</strong> anagrafici, codici fiscali, recapiti, estremi e copie di documenti di identità, dati lavorativi, reddituali (buste paga, CU, modelli Redditi, cedolini pensione), patrimoniali, bancari (IBAN, estratti conto), finanziari e creditizi (CRIF/SIC, impegni in corso).', '<strong>Categorie particolari (art. 9 GDPR) e dati giudiziari (art. 10 GDPR):</strong> limitatamente a quanto contenuto nella documentazione allegata alle pratiche istruttorie (es. trattenute sindacali, indennità di malattia/maternità o invalidità risultanti da buste paga o cedolini per cessione del quinto; questionari sanitari per polizze assicurative CPI; visure protesti, pignoramenti o carichi pendenti).'], true],
        ['Operazioni di trattamento', "Raccolta, registrazione, organizzazione, strutturazione, conservazione su infrastruttura cloud situata nello Spazio Economico Europeo (SEE), consultazione, elaborazione funzionale all'istruttoria, trasmissione cifrata su impulso del Titolare, backup e cancellazione."],
        ['Durata del trattamento', "Per l'intera durata del Contratto principale e fino al completamento delle procedure di restituzione e cancellazione certificata di cui al successivo punto 2.9."],
    ];
    $pec = $company->pec ?: '[PEC '.$company->name.']';
    $dpo = $company->email ?: '[Email DPO / Referente Privacy]';
    $istruzioni = [
        ['2.1', 'Canale ufficiale per notifiche Data Breach (entro 24 ore)', "Ogni segnalazione di violazione dei dati personali (o sospetta violazione) deve essere inviata contestualmente via PEC a {$pec} e via email al DPO / Referente Privacy all'indirizzo {$dpo}, riportando nell'oggetto \"URGENTE - NOTIFICA DATA BREACH ART. 33 GDPR\". La prima notifica entro 24 ore dalla scoperta deve indicare natura della violazione, categorie e numero approssimativo di interessati e record coinvolti, misure tecniche immediate adottate per contenere l'incidente e recapiti diretti del referente tecnico; seguono aggiornamenti ogni 12 ore fino alla chiusura dell'incidente."],
        ['2.2', 'Segregazione logica della rete collaboratori OAM (RBAC) e MFA', "Il sistema deve garantire una rigorosa compartimentazione logica dei dati affinché ciascun collaboratore o punto operativo della rete distributiva del Titolare possa accedere esclusivamente alle anagrafiche e ai fascicoli di propria competenza, riservando le viste aggregate ai soli profili amministrativi/direzionali espressamente autorizzati da {$company->name}. L'autenticazione a più fattori (MFA) deve essere attiva e obbligatoria per tutti gli account utente e amministrativi."],
        ['2.3', 'Moduli di Intelligenza Artificiale / Automazione e divieto di addestramento', "Ove attivati, i moduli di Intelligenza Artificiale, OCR intelligente o automazione operano esclusivamente su infrastrutture localizzate nello Spazio Economico Europeo (o soggette alle garanzie di cui al Capo V GDPR preventivamente autorizzate dal Titolare nel Documento D), con elaborazione isolata per singolo tenant. È fatto espresso divieto al Responsabile e ai suoi sub-fornitori di utilizzare prompt, testi, metadati o documenti caricati dal Titolare per l'addestramento (training), il fine-tuning o il miglioramento condiviso dei modelli AI."],
        ['2.4', 'Cifratura, protezione perimetrale e gestione vulnerabilità', "Tutti i dati devono essere cifrati in transito mediante protocollo TLS 1.2 o superiore e cifrati a riposo (database, repository documentali e volumi di backup) con algoritmi standard robusti (es. AES-256) e separazione delle chiavi crittografiche. Il Responsabile garantisce l'applicazione tempestiva delle patch di sicurezza critiche (entro 72 ore dal rilascio) e l'esecuzione almeno annuale di Vulnerability Assessment e Penetration Test da parte di soggetti qualificati."],
        ['2.5', 'Tracciamento (Audit Log), alert anti-esfiltrazione e Amministratori di Sistema', "Il software deve registrare in modo integro e non alterabile gli eventi di accesso e le operazioni critiche (login, consultazione fascicoli, download/esportazione documenti, modifica anagrafiche o coordinate IBAN, cancellazioni) conservando i log applicativi per almeno 24 mesi (o 12 mesi secondo policy applicativa documentata) e rendendoli consultabili ed esportabili dal Titolare, con attivazione di alert o blocchi su esportazioni massive da parte di utenze non amministrative ove tecnicamente supportato. I log degli Amministratori di Sistema del Fornitore (inclusi gli accessi per assistenza remota) devono essere conservati in modo inalterabile per almeno 6 mesi ai sensi del Provvedimento del Garante del 27/11/2008 ed esibiti su richiesta ai sensi dell'art. 2, punto 4 del Documento B."],
        ['2.6', 'Data Retention e cancellazione selettiva per scadenza termini', "Il CRM deve consentire agli amministratori autorizzati del Titolare di impostare regole di conservazione differenziate o di eseguire la cancellazione selettiva e definitiva di singoli fascicoli e documenti allegati (inclusi i dati particolari ex art. 9 GDPR), in conformità al piano di conservazione del Titolare (es. eliminazione dei lead non convertiti decorsi 24 mesi o revoca consenso, distinta dalla conservazione decennale delle pratiche perfezionate)."],
        ['2.7', 'Continuità operativa, Backup e Portabilità Antiriciclaggio', "Il Responsabile esegue backup automatici almeno giornalieri su siti geograficamente ridondati all'interno dello Spazio Economico Europeo, verificandone periodicamente la ripristinabilità tramite test documentati. Per consentire al Titolare l'adempimento degli obblighi di conservazione decennale previsti dalla normativa antiriciclaggio (D.Lgs. 231/2007), il software deve permettere in qualsiasi momento l'esportazione massiva e on-demand dei dati strutturati (CSV/JSON) e dei fascicoli documentali allegati (PDF) completi di metadati e riferimenti temporali."],
        ['2.8', 'Gestione delle richieste degli interessati (Artt. 15-22 GDPR)', "Qualora un interessato rivolga direttamente al Responsabile una richiesta di esercizio dei diritti ai sensi degli artt. 15-22 GDPR, il Responsabile non deve fornire risposta nel merito ma inoltrare tempestivamente la richiesta al Titolare entro e non oltre 2 (due) giorni lavorativi dalla ricezione, astenendosi da qualsiasi iniziativa autonoma e collaborando per l'estrazione o rettifica dei dati richiesti."],
        ['2.9', 'Restituzione e cancellazione certificata a fine rapporto', "Alla cessazione del Contratto per qualsiasi causa, il Responsabile mette a disposizione del Titolare per 30 (trenta) giorni solari un'esportazione completa, integrale e leggibile (in formato aperto strutturato e documentale) di tutti i database e dei documenti caricati. Decorsi i 30 giorni e ricevuta conferma scritta di avvenuta acquisizione da parte del Titolare, il Responsabile procede entro i successivi 15 (quindici) giorni alla cancellazione irreversibile dei dati dagli ambienti di produzione e, entro un massimo di 90 (novanta) giorni dalla cessazione, alla sovrascrittura definitiva delle copie di backup, rilasciando attestazione scritta sottoscritta dal legale rappresentante."],
        ['2.10', 'Verifiche ispettive, Autorità di Vigilanza e Banche Mandanti', "Il Responsabile garantisce supporto operativo e documentale in occasione delle verifiche disposte dal Titolare, dal DPO, dal Garante Privacy, dall'OAM, dalla Banca d'Italia, dall'UIF nonché dagli organi di controllo delle Banche e degli Intermediari Finanziari mandanti nei limiti e con le modalità stabilite dall'art. 4 del Documento B."],
    ];
@endphp
<div class="doc-title-box">
    <div class="doc-title">Documento C — Istruzioni documentate al Responsabile del trattamento</div>
    <div class="doc-subtitle">Allegato tecnico-operativo vincolante all'Atto di Nomina ex Art. 28, par. 3, lett. a) GDPR (Documento B){{ ($company->is_oam_registered ?? true) ? ' — Ambito Mediazione Creditizia' : '' }}</div>
</div>
<table style="width:100%; border-collapse:collapse;">
    <tr><th style="width:28%; {{ $cell }} text-align:left;">Campo</th><th style="{{ $cell }} text-align:left;">Dettaglio</th></tr>
    <tr><td style="{{ $cell }}"><strong>Titolare del Trattamento</strong></td><td style="{{ $cell }}">{{ $company->name }}@if($company->address), con sede legale in {{ $company->address }}@endif, C.F. e P.IVA {{ $company->vat_number ?: $blank }}{{ ($company->is_oam_registered ?? true) ? ", iscritta all'Elenco dei Mediatori Creditizi tenuto dall'OAM" : '' }}@if($legalRepresentative), in persona del Legale Rappresentante pro tempore {{ $legalRepresentative }}@endif</td></tr>
    <tr><td style="{{ $cell }}"><strong>Responsabile del Trattamento</strong></td><td style="{{ $cell }}">{{ $processor->name }}{{ filled($processor->vat_number) ? ', P.IVA / C.F. '.$processor->vat_number : '' }}, sede legale: {{ $processor->address ?: $blank }}@if ($processor->legal_representative), legale rappresentante: {{ $processor->legal_representative }}@endif</td></tr>
    @if ($processor->dpo_contact)
    <tr><td style="{{ $cell }}"><strong>DPO / referente privacy del Responsabile</strong></td><td style="{{ $cell }}">{{ $processor->dpo_contact }}</td></tr>
    @endif
    <tr><td style="{{ $cell }}"><strong>Software / Servizio oggetto di nomina</strong></td><td style="{{ $cell }}">{{ $softwareName }} — Cloud / SaaS</td></tr>
    <tr><td style="{{ $cell }}"><strong>Riferimento Contratto / Atto di Nomina</strong></td><td style="{{ $cell }}">{{ $contractRef }} — Rif. Documento B (Atto di Nomina)</td></tr>
</table>

<h2>1. Perimetro e Caratteristiche del Trattamento</h2>
<table style="width:100%; border-collapse:collapse;">
    <tr><th style="width:28%; {{ $cell }} text-align:left;">Elemento del Trattamento</th><th style="{{ $cell }} text-align:left;">Descrizione Vincolante</th></tr>
    @foreach($perimetro as $row)
    <tr>
        <td style="{{ $cell }}"><strong>{{ $row[0] }}</strong></td>
        <td style="{{ $cell }}">
            @if(is_array($row[1]))
                @foreach($row[1] as $line)<div style="margin-bottom:3px;">{!! ($row[2] ?? false) ? $line : '&bull; '.e($line) !!}</div>@endforeach
            @else
                {{ $row[1] }}
            @endif
        </td>
    </tr>
    @endforeach
</table>

<h2>2. Istruzioni Tecniche e Organizzative Vincolanti</h2>
@foreach($istruzioni as [$n, $label, $text])
<p><strong>{{ $n }} {{ $label }}:</strong> {{ $text }}</p>
@endforeach

<h2>3. Sottoscrizione e Accettazione</h2>
<table class="signatures-table" style="page-break-inside: avoid;">
    <tr>
        <td><strong>Per il Titolare del Trattamento</strong><br>Società: {{ $company->name }}<br>Il Legale Rappresentante: {{ $legalRepresentative ?: $blank }}<br>Data: {{ $date->format('d/m/Y') }}<br>@include('documents._firma-titolare')<div class="signature-line">Timbro e firma del Titolare del Trattamento</div></td>
        <td><strong>Per presa visione e accettazione, il Responsabile</strong><br>Società: {{ $processor->name }}<br>Il Legale Rappresentante: {{ $processor->legal_representative ?: $blank }}<br>Data: ____/____/________<div class="signature-line">Timbro e firma del Responsabile del Trattamento</div></td>
    </tr>
</table>
@endsection
