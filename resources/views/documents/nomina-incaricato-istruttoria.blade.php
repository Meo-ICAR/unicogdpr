@extends('documents.layout')

@section('title', 'Atto di designazione a Persona Autorizzata al trattamento (Back-Office / Istruttoria) - ' . $employee->full_name)

@section('content')
@php($blank = '________________')
<div class="doc-title-box">
    <div class="doc-title">Atto di designazione a Persona Autorizzata al trattamento dei dati personali — Area Back-Office</div>
    <div class="doc-subtitle">Istruzioni operative vincolanti ai sensi dell'Art. 29 e Art. 32, par. 4 Reg. (UE) 2016/679 e dell'Art. 2-quaterdecies D.Lgs. 196/2003</div>
</div>
<p>
    <strong>Titolare del Trattamento:</strong> {{ $company->name }}, sede legale in {{ $company->address ?: $blank }}, C.F. e P.IVA {{ $company->vat_number ?: $blank }}, iscritta all'Elenco dei Mediatori Creditizi tenuto dall'OAM{{ $company->pec ? ', PEC '.$company->pec : '' }}, Email DPO: {{ $company->email_referee ?: $blank }}, in persona del Legale Rappresentante {{ $legalRepresentative ?: $blank }}<br>
    <strong>Persona Autorizzata (Incaricato):</strong> {{ $employee->full_name }}{{ filled($employee->tax_code) ? ' | Codice Fiscale: '.$employee->tax_code : '' }}<br>
    <strong>Sede / Unità Operativa:</strong> {{ $employee->department ?: $blank }} | <strong>Qualifica:</strong> Addetto/a Back-Office &amp; Istruttoria Pratiche
</p>
<p>Premesso che: il Regolamento (UE) 2016/679 (GDPR), agli artt. 29 e 32, par. 4, nonché l'art. 2-quaterdecies del D.Lgs. 196/2003 (Codice Privacy), stabiliscono che chiunque agisca sotto l'autorità del Titolare del trattamento e abbia accesso a dati personali non può trattare tali dati se non è istruito in tal senso dal Titolare; con il presente atto <strong>{{ $company->name }}</strong> La designa formalmente quale <strong>Persona Autorizzata al trattamento dei dati personali</strong> per le mansioni assegnate nell'ambito dell'<strong>Area Back-Office</strong>.</p>

<h2>1. Ambito del Trattamento Autorizzato (Profilo Operativo Back-Office)</h2>
<table style="width:100%; border-collapse:collapse;">
    <tr><td style="width:30%; border:1px solid #999; padding:4px;"><strong>Operazioni e mansioni consentite</strong></td><td style="border:1px solid #999; padding:4px;">Ricezione, controllo formale e documentale delle pratiche di finanziamento (mutui, prestiti personali, cessione del quinto/delegazione di pagamento) e polizze assicurative connesse trasmesse dalla rete dei collaboratori OAM; verifica della completezza e validità delle informative privacy sottoscritte dai clienti; data entry, aggiornamento e monitoraggio stato pratica su CRM aziendale; archiviazione digitale ordinata dei fascicoli; caricamento documentale sui portali degli istituti bancari/finanziari e compagnie assicurative mandanti; gestione delle integrazioni documentali e delle liquidazioni.</td></tr>
    <tr><td style="border:1px solid #999; padding:4px;"><strong>Categorie di interessati</strong></td><td style="border:1px solid #999; padding:4px;">Clienti richiedenti/intestatari e coobbligati/garanti di contratti di finanziamento e coperture assicurative; collaboratori iscritti all'Elenco OAM e referenti della rete commerciale; referenti di banche, finanziarie e compagnie assicurative.</td></tr>
    <tr><td style="border:1px solid #999; padding:4px;"><strong>Categorie di dati accessibili</strong></td><td style="border:1px solid #999; padding:4px;"><strong>Dati comuni:</strong> dati anagrafici, codice fiscale, estremi e copia dei documenti d'identità, recapiti, stato civile e composizione nucleo familiare, dati lavorativi/pensionistici (buste paga, CU, cedolini pensione, contratti di lavoro), dati reddituali/patrimoniali, IBAN, informazioni creditizie/CRIF, preventivi e contratti di finanziamento;<br><strong>Dati particolari (art. 9 GDPR) e giudiziari (art. 10 GDPR):</strong> esclusivamente nei limiti strettamente necessari all'istruttoria della singola pratica (es. trattenute sindacali/cessioni emergenti da busta paga o quota cedibile, questionari anamnestici/sanitari per polizze assicurative CPI, visure protesti/pregiudizievoli o certificati dei carichi pendenti/casellario richiesti dall'ente erogante).</td></tr>
    <tr><td style="border:1px solid #999; padding:4px;"><strong>Strumenti e banche dati autorizzati</strong></td><td style="border:1px solid #999; padding:4px;">Postazione di lavoro aziendale (PC/notebook assegnato), CRM, gestionale, repository documentale aziendale, casella email aziendale nominativa, scanner/stampanti di rete aziendali e portali web degli istituti bancari/finanziari convenzionati mediante credenziali personali dedicate.</td></tr>
</table>
@if(!empty($roleProfiles))
<p>In ragione del ruolo ricoperto, la presente designazione è personalizzata come segue:</p>
<ul>
    @foreach($roleProfiles as $profile)
    <li><strong>{{ $profile['titolo'] }}</strong> &mdash; ambito: {{ $profile['ambito'] }} <em>Istruzione specifica:</em> {{ $profile['istruzioni'] }}</li>
    @endforeach
</ul>
@endif

<h2>2. Istruzioni Operative Vincolanti di Sicurezza e Riservatezza</h2>
<p><strong>2.1 Liceità, minimizzazione e verifica dell'informativa privacy:</strong> Trattare i dati personali esclusivamente per l'istruttoria e la lavorazione delle pratiche assegnate, astenendosi da qualsiasi consultazione o estrazione per curiosità personale o per finalità estranee al servizio. Prima di caricare una pratica sui sistemi aziendali o sui portali degli istituti eroganti, verificare sempre la presenza e la corretta sottoscrizione dell'informativa privacy e dei consensi ove richiesti.</p>
<p><strong>2.2 Custodia delle credenziali e divieto di condivisione (Art. 32 GDPR):</strong> Custodire con la massima diligenza le password personali (CRM, repository documentale, email aziendale, portali banche/finanziarie) e i dispositivi di autenticazione a due fattori (2FA/OTP). È severamente vietato comunicare le proprie credenziali a colleghi, collaboratori OAM o terzi, così come utilizzare postazioni lasciate incustodite da altri utenti.</p>
<p><strong>2.3 Sicurezza della postazione e regola della "scrivania pulita" (Clean Desk):</strong> Bloccare sempre lo schermo del PC (Win+L) ogni volta che ci si allontana anche momentaneamente dalla postazione. Non lasciare fascicoli cartacei, copie di documenti d'identità, buste paga o questionari sanitari incustoditi sulle scrivanie o nei vassoi delle stampanti condivise; al termine della giornata lavorativa riporre ogni documento cartaceo negli armadi chiusi a chiave e distruggere tramite distruggidocumenti eventuali stampe errate o copie superflue.</p>
<p><strong>2.4 Archiviazione sul repository aziendale e divieto di salvataggio locale o su supporti esterni:</strong> Salvare i fascicoli digitali esclusivamente nelle cartelle strutturate del repository documentale aziendale o nei campi allegati del CRM autorizzato. È vietato conservare permanentemente copie di documenti dei clienti sul desktop locale, su chiavette USB personali, su servizi cloud privati o inviarli verso indirizzi email personali.</p>
<p><strong>2.5 Comunicazioni esterne e trasmissione sicura dei fascicoli:</strong> Prima di inviare email o caricare allegati sui portali bancari/finanziari, verificare con attenzione l'esattezza del destinatario e la corrispondenza dei documenti al nominativo della pratica onde evitare invii errati a terzi. Non trasmettere dati particolari (es. questionari sanitari) tramite canali non protetti o messaggistica istantanea non autorizzata (es. WhatsApp personale).</p>
<p><strong>2.6 Esercizio dei diritti degli interessati e segnalazione immediata di Data Breach:</strong> Trasmettere tempestivamente al DPO aziendale ({{ $company->email_referee ?: $blank }}) qualsiasi richiesta ricevuta da clienti o collaboratori avente ad oggetto l'accesso, la rettifica, la cancellazione o l'opposizione al trattamento dei dati. Segnalare <strong>immediatamente</strong> al Responsabile d'Area e al DPO qualsiasi anomalia o incidente di sicurezza (es. smarrimento/furto di dispositivi o fascicoli cartacei, invio di una pratica o busta paga al destinatario sbagliato, sospetto phishing o compromissione delle credenziali).</p>
<p><strong>2.7 Obbligo permanente di riservatezza:</strong> L'obbligo di mantenere il più assoluto riserbo sui dati personali, finanziari e sulle informazioni aziendali conosciute in ragione delle mansioni di Back-Office permane anche in caso di cambio mansione e dopo la cessazione, per qualsiasi causa, del rapporto di lavoro o collaborazione con {{ $company->name }}.</p>
@if(!empty($customInstructions))
<h2>Istruzioni Specifiche Aggiuntive</h2>
<p>{!! nl2br(e($customInstructions)) !!}</p>
@endif

<h2>3. Sottoscrizione per Ricevuta, Accettazione e Impegno</h2>
<table class="signatures-table" style="page-break-inside: avoid;">
    <tr>
        <td><strong>Il Titolare del Trattamento</strong><br>Società: {{ $company->name }}<br>Il Legale Rappresentante: {{ $legalRepresentative ?: $blank }}<br>Luogo e Data: {{ $date->format('d/m/Y') }}@include('documents._firma-titolare')<div class="signature-line">Timbro e firma del Titolare del Trattamento</div></td>
        <td><strong>La Persona Autorizzata (Addetto/a Back-Office)</strong><br>Il/La sottoscritto/a {{ $employee->full_name }} dichiara di aver ricevuto copia del presente atto, di averne compreso il contenuto e di impegnarsi a rispettare scrupolosamente le istruzioni impartite.<br>Data: ____/____/________<div class="signature-line">Firma per ricevuta e accettazione dell'Autorizzato/a</div></td>
    </tr>
</table>
@endsection
