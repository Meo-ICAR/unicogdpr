@extends('documents.layout')

@section('title', 'Documento C - Istruzioni documentate (collaboratore OAM) - ' . $processor->name)

@section('content')
@php($blank = '________________')
<div class="doc-title-box">
    <div class="doc-title">Documento C — Istruzioni documentate al Responsabile del trattamento (Collaboratore rete OAM)</div>
    <div class="doc-subtitle">Allegato tecnico-operativo vincolante al Documento B ex Art. 28, par. 3 e Art. 32 Reg. (UE) 2016/679</div>
</div>
<p>
    <strong>Preponente / Titolare del Trattamento:</strong> {{ $company->name }}, sede legale in {{ $company->address ?: $blank }}, C.F. e P.IVA {{ $company->vat_number ?: $blank }}@if($company->pec), PEC {{ $company->pec }}@endif, iscritta all'Elenco dei Mediatori Creditizi tenuto dall'OAM, Email DPO: {{ $company->email_referee ?: $blank }}, in persona del Legale Rappresentante {{ $legalRepresentative ?: $blank }}<br>
    <strong>Collaboratore OAM / Responsabile:</strong> {{ $processor->name }}, con domicilio/sede in {{ $processor->address ?: $blank }}{{ filled($processor->vat_number) ? ', C.F. / P.IVA '.$processor->vat_number : '' }}, iscritto nella Sezione Collaboratori dell'Elenco tenuto dall'OAM{{ filled($processor->pec) ? ', PEC '.$processor->pec : '' }}<br>
    <strong>Attività oggetto di istruzioni:</strong> Promozione commerciale, ricontatto lead assegnati, raccolta documentazione anagrafica/reddituale/assicurativa della clientela, identificazione adeguata verifica antiriciclaggio (D.Lgs. 231/2007) e caricamento pratiche sui sistemi aziendali del Titolare
</p>

<h2>1. Perimetro e Caratteristiche del Trattamento</h2>
<table style="width:100%; border-collapse:collapse;">
    <tr><td style="width:30%; border:1px solid #999; padding:4px;"><strong>Oggetto e natura del trattamento</strong></td><td style="border:1px solid #999; padding:4px;">Contatto commerciale dei potenziali clienti (inclusi i lead assegnati dal Titolare), raccolta delle richieste di preventivo e della modulistica contrattuale/precontrattuale, acquisizione e verifica formale dei documenti d'identità, reddituali e assicurativi dei richiedenti, adempimenti di adeguata verifica antiriciclaggio (D.Lgs. 231/2007) e caricamento/trasmissione delle pratiche esclusivamente tramite il gestionale e la casella di posta aziendale nominativa del Titolare.</td></tr>
    <tr><td style="border:1px solid #999; padding:4px;"><strong>Finalità del trattamento</strong></td><td style="border:1px solid #999; padding:4px;">Esclusivamente la promozione, l'istruttoria preliminare e il collocamento di contratti di finanziamento (mutui, prestiti personali, cessione del quinto/delegazione di pagamento) e coperture assicurative accessorie per conto del Titolare.</td></tr>
    <tr><td style="border:1px solid #999; padding:4px;"><strong>Categorie di interessati</strong></td><td style="border:1px solid #999; padding:4px;">Potenziali clienti (lead), clienti richiedenti/intestatari di finanziamenti, eventuali coobbligati/garanti e delegati/procuratori.</td></tr>
    <tr><td style="border:1px solid #999; padding:4px;"><strong>Categorie di dati personali trattati</strong></td><td style="border:1px solid #999; padding:4px;"><strong>Dati comuni:</strong> dati anagrafici, codice fiscale, estremi e copie di documenti d'identità e tessera sanitaria, recapiti telefonici ed email, residenza/domicilio, stato civile e nucleo familiare, situazione lavorativa/pensionistica (buste paga, CU, cedolini pensione, contratto di lavoro), dati reddituali e patrimoniali, IBAN, impegni finanziari in corso;<br><strong>Dati particolari (art. 9 GDPR) e giudiziari (art. 10 GDPR):</strong> nei soli limiti strettamente necessari all'istruttoria creditizia o assicurativa (es. trattenute sindacali/cessioni emergenti da busta paga o quota cedibile, questionari sanitari per polizze CPI, visure protesti/pregiudizievoli).</td></tr>
    <tr><td style="border:1px solid #999; padding:4px;"><strong>Durata del trattamento</strong></td><td style="border:1px solid #999; padding:4px;">Per l'intera durata del contratto di collaborazione OAM; per i lead commerciali non convertiti assegnati dal Titolare, l'utilizzo e la conservazione sono limitati a un massimo di <strong>3 (tre) mesi</strong> dall'assegnazione, salvo diversa indicazione scritta del Titolare.</td></tr>
</table>

<h2>2. Istruzioni Tecniche e Organizzative Vincolanti per la Rete OAM</h2>
<p><strong>2.1 Consegna obbligatoria dell'Informativa Privacy e gestione Lead (Artt. 13–14 GDPR):</strong> Prima di raccogliere qualsiasi documento o dato istruttorio dal cliente, il Collaboratore OAM deve consegnare l'Informativa Privacy ufficiale del Titolare e far sottoscrivere le relative dichiarazioni di presa visione e consenso. Qualora il contatto avvenga su un lead commerciale assegnato dal Titolare, il Collaboratore deve rendere al primo contatto l'informativa ex art. 14 GDPR, rispettare immediatamente eventuali richieste di opt-out/opposizione e non trattenere i dati dei contatti non convertiti oltre 3 mesi.</p>
<p><strong>2.2 Uso esclusivo del gestionale e della posta aziendale (divieto di archivi locali):</strong> Tutti i dati e i documenti dei clienti devono essere inseriti e trasmessi esclusivamente mediante i due strumenti autorizzati messi a disposizione dal Titolare: il gestionale e la casella di posta aziendale nominativa. È severamente vietato creare fogli Excel paralleli, database locali su PC/cloud privati o inviare buste paga, documenti d'identità e questionari sanitari tramite caselle email personali o app di messaggistica non aziendali (es. WhatsApp personale).</p>
<p><strong>2.3 Sicurezza dei dispositivi e delle credenziali personali (Art. 32 GDPR):</strong> Le credenziali personali assegnate al Collaboratore per l'accesso al gestionale e alla casella email aziendale sono strettamente personali e non cedibili a terzi. I dispositivi informatici (PC, notebook, tablet, smartphone) utilizzati per l'attività devono essere protetti da password/biometria complessa, crittografia del disco, blocco automatico dello schermo, sistema operativo aggiornato e software antivirus/antimalware attivo, evitando l'accesso al gestionale o alla webmail da reti Wi-Fi pubbliche non protette.</p>
<p><strong>2.4 Custodia dei fascicoli cartacei e regola della "scrivania pulita":</strong> I contratti sottoscritti in originale e le copie cartacee dei documenti d'identità o reddituali dei clienti devono essere custoditi in armadi o cassettiere chiusi a chiave presso l'ufficio/punto operativo del Collaboratore (non lasciati incustoditi su scrivanie o in autovetture) e trasmessi tempestivamente in originale alla sede centrale del Titolare, distruggendo tramite distruggidocumenti eventuali copie di lavoro superflue.</p>
<p><strong>2.5 Canale ufficiale per notifiche Data Breach (entro 24 ore):</strong> Qualora il Collaboratore OAM subisca o rilevi un incidente di sicurezza o una violazione dei dati personali (es. furto o smarrimento di smartphone/PC aziendale, sottrazione o smarrimento di una borsa/fascicolo cartaceo contenente documenti dei clienti, invio di una pratica al destinatario sbagliato o sospetto furto di credenziali), deve informare il Titolare senza ingiustificato ritardo, ed entro e non oltre 24 ore dalla scoperta, contestualmente via PEC{{ $company->pec ? ' a '.$company->pec : '' }} e via email al DPO {{ $company->email_referee ?: $blank }}, indicando nell'oggetto <em>"URGENTE - NOTIFICA DATA BREACH ART. 33 GDPR - COLLABORATORE OAM"</em>.</p>
<p><strong>2.6 Esercizio dei diritti degli interessati e cessazione del rapporto:</strong> Ogni richiesta di accesso, rettifica o cancellazione ricevuta da un cliente va inoltrata entro 24 ore al DPO ({{ $company->email_referee ?: $blank }}). Alla cessazione della collaborazione OAM, il Collaboratore restituisce entro 5 giorni ogni fascicolo cartaceo e cancella definitivamente dai propri dispositivi ogni file relativo a clienti o lead del Titolare.</p>

@if(!empty($specialClauses))
<h2>2 bis. Clausole particolari</h2>
@foreach($specialClauses as $clause)
<p>{{ $clause }}</p>
@endforeach
@endif

<h2>3. Sottoscrizione e Accettazione</h2>
<table class="signatures-table" style="page-break-inside: avoid;">
    <tr>
        <td><strong>Il Preponente / Titolare del Trattamento</strong><br>Società: {{ $company->name }}<br>Il Legale Rappresentante: {{ $legalRepresentative ?: $blank }}<br>@include('documents._firma-titolare')<div class="signature-line">Timbro e firma del Titolare del Trattamento</div></td>
        <td><strong>Il Collaboratore OAM / Responsabile del Trattamento</strong><br>Il Collaboratore OAM: {{ $processor->name }}<br>Luogo e Data: ____________, ____/____/________<div class="signature-line">Timbro e firma per accettazione del Responsabile</div></td>
    </tr>
</table>
@endsection
