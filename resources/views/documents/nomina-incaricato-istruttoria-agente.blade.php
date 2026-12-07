@extends('documents.layout')

@section('title', 'Atto di designazione a Persona Autorizzata (profilo misto agente e istruttoria) - ' . $employee->full_name)

@section('content')
@php($blank = '________________')
<div class="doc-title-box">
    <div class="doc-title">Atto di designazione a Persona Autorizzata al trattamento (Art. 29 GDPR) — Profilo misto: dipendente agente e addetto istruttoria</div>
    <div class="doc-subtitle">Conferimento di autorizzazione al trattamento dei dati personali e istruzioni operative vincolanti per dipendenti con doppia mansione (Front-Office commerciale OAM e Back-Office istruttorio)</div>
</div>
<p>
    <strong>Titolare del Trattamento:</strong> {{ $company->name }}, sede legale in {{ $company->address ?: $blank }}, C.F. e P.IVA {{ $company->vat_number ?: $blank }}, iscritta all'Elenco dei Mediatori Creditizi tenuto dall'OAM{{ $company->pec ? ', PEC '.$company->pec : '' }}, Email DPO: {{ $company->email_referee ?: $blank }}, in persona del Legale Rappresentante {{ $legalRepresentative ?: $blank }}<br>
    <strong>Dipendente Autorizzato (Profilo Misto):</strong> {{ $employee->full_name }}{{ filled($employee->tax_code) ? ' | C.F.: '.$employee->tax_code : '' }}<br>
    <strong>Mansione / Qualifica:</strong> Dipendente con doppio ruolo operativo (Promozione Commerciale / Agente OAM n. {{ $employee->oam_code ?: $blank }}@if($employee->oam_at), iscritto dal {{ $employee->oam_at->format('d/m/Y') }}@endif e Istruttoria Pratiche Back-Office)<br>
    <strong>Email aziendale nominativa:</strong> {{ $employee->email ?: $blank }}
</p>

<h2>1. Oggetto della Designazione e Perimetro Applicativo Autorizzato</h2>
<p><strong>1.1 Designazione ex Art. 29 GDPR:</strong> In relazione al rapporto di lavoro subordinato in essere e alle mansioni miste assegnate di promozione commerciale verso la clientela nonché di istruttoria e lavorazione delle pratiche di finanziamento (mutui, prestiti personali, cessione del quinto/delegazione di pagamento) e polizze assicurative accessorie, <strong>{{ $company->name }}</strong> La designa formalmente quale <strong>Persona Autorizzata al trattamento dei dati personali</strong> ai sensi dell'art. 29 del Regolamento (UE) 2016/679 (GDPR) e dell'art. 2-<em>quaterdecies</em> del D.Lgs. 196/2003.</p>
<p><strong>1.2 Strumenti informatici autorizzati:</strong> In virtù del doppio profilo operativo assegnato, Lei è autorizzato ad accedere, mediante credenziali strettamente personali e autenticazione forte (2FA/MFA), al gestionale aziendale, alla propria casella di posta aziendale nominativa, al CRM, al repository documentale e ai portali degli istituti bancari/finanziari/assicurativi mandanti limitatamente alle abilitazioni concesse dalla Direzione.</p>
@if(!empty($roleProfiles))
<p>In ragione del ruolo ricoperto, la presente designazione è personalizzata come segue:</p>
<ul>
    @foreach($roleProfiles as $profile)
    <li><strong>{{ $profile['titolo'] }}</strong> &mdash; ambito: {{ $profile['ambito'] }} <em>Istruzione specifica:</em> {{ $profile['istruzioni'] }}</li>
    @endforeach
</ul>
@endif

<h2>2. Istruzioni Operative Vincolanti (Front-Office Commerciale e Back-Office Istruttorio)</h2>
<p><strong>2.1 Raccolta precontrattuale, Informativa Privacy e gestione Lead (Attività Front-Office):</strong> Prima di acquisire documenti reddituali o sanitari dal cliente, Lei deve consegnare l'Informativa Privacy ufficiale di {{ $company->name }} e raccogliere le relative sottoscrizioni per presa visione e per i consensi specifici (consenso esplicito ex art. 9.2.a GDPR per i questionari sanitari delle polizze CPI e consenso marketing ex art. 6.1.a GDPR). I lead commerciali assegnati devono essere lavorati esclusivamente all'interno dei sistemi aziendali e, se non convertiti in pratica istruita, non possono essere trattenuti o ricontattati oltre <strong>3 mesi</strong> dall'assegnazione, rispettando immediatamente ogni richiesta di <em>opt-out</em>.</p>
<p><strong>2.2 Principio di segregazione dei controlli ("Regola dei Quattro Occhi" – OAM / AML):</strong> A tutela dell'integrità dei controlli di conformità OAM e Antiriciclaggio (D.Lgs. 231/2007), è fatto espresso divieto di <strong>auto-validare il controllo documentale finale, la completezza dei consensi privacy o la profilatura di adeguata verifica AML sulle pratiche da Lei stesso acquisite commercialmente</strong>. Per tali pratiche, la verifica istruttoria di secondo livello e l'inoltro definitivo all'istituto erogante devono essere eseguiti da un diverso addetto Back-Office o dalla funzione Compliance/AML.</p>
<p><strong>2.3 Lavorazione pratiche, controllo destinatari e archiviazione (Attività Back-Office):</strong> Nello svolgimento delle attività istruttorie su pratiche assegnate, Lei deve verificare preventivamente la completezza dell'informativa privacy sottoscritta prima di trasmettere il fascicolo agli istituti mandanti, archiviare i documenti esclusivamente nelle cartelle aziendali dedicate (con divieto di salvataggio sul desktop locale del PC o su chiavette USB personali) e controllare sempre l'esattezza dei destinatari prima di inviare email con allegati sensibili.</p>
<p><strong>2.4 Sicurezza in mobilità fuori sede, divieto chat personali e Clean Desk:</strong> È severamente vietato utilizzare caselle email personali o app di messaggistica non aziendali (es. WhatsApp personale) per ricevere o trasmettere documenti d'identità, buste paga, cedolini pensione o questionari sanitari dei clienti. Durante l'attività fuori sede presso la clientela, i dispositivi aziendali (notebook, smartphone, tablet) e i fascicoli cartacei non devono mai essere lasciati incustoditi in luoghi pubblici o autovetture; in ufficio vige la regola della <em>scrivania pulita</em> (<em>Clean Desk</em>), il blocco schermo automatico entro 3 minuti e la custodia dei documenti cartacei in armadi chiusi a chiave.</p>
<p><strong>2.5 Segnalazione immediata di Data Breach (entro 24 ore) e Diritti degli Interessati:</strong> Qualsiasi incidente di sicurezza (smarrimento/furto di dispositivi o fascicoli cartacei, invio di pratiche a destinatari errati, sospetta compromissione delle credenziali) deve essere segnalato immediatamente — e comunque entro e non oltre <strong>24 ore</strong> — contestualmente via PEC{{ $company->pec ? ' a '.$company->pec : '' }} e via email al DPO {{ $company->email_referee ?: $blank }}. Ogni richiesta privacy (accesso, cancellazione, opposizione) ricevuta da clienti va inoltrata entro 24 ore al DPO ({{ $company->email_referee ?: $blank }}).</p>
@if(!empty($customInstructions))
<h2>Istruzioni Specifiche Aggiuntive</h2>
<p>{!! nl2br(e($customInstructions)) !!}</p>
@endif

<h2>3. Sottoscrizione e Impegno alla Riservatezza</h2>
<table class="signatures-table" style="page-break-inside: avoid;">
    <tr>
        <td><strong>Il Titolare del Trattamento</strong><br>Società: {{ $company->name }}<br>Il Legale Rappresentante: {{ $legalRepresentative ?: $blank }}<br>Luogo e Data: {{ $date->format('d/m/Y') }}@include('documents._firma-titolare')<div class="signature-line">Timbro e firma del Titolare del Trattamento</div></td>
        <td><strong>Il Dipendente Autorizzato (Profilo Misto)</strong><br>Il Dipendente: {{ $employee->full_name }}<br>Dichiarazione: Dichiaro di aver ricevuto, letto e compreso il presente Atto di Designazione e le relative istruzioni vincolanti, impegnandomi al segreto professionale anche dopo la cessazione del rapporto di lavoro.<br>Luogo e Data: ____________, ____/____/________<div class="signature-line">Firma leggibile del Dipendente per accettazione</div></td>
    </tr>
</table>
@endsection
