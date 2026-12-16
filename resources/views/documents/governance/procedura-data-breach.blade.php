@extends('documents.layout')
@section('title', 'Procedura di gestione dei data breach - ' . $company->name)
@section('content')
<div class="doc-title-box">
    <div class="doc-title">Procedura di gestione delle violazioni dei dati personali</div>
    <div class="doc-subtitle">Data breach - artt. 33 e 34 GDPR</div>
</div>
@include('documents.governance._intro')
<h2>1. Definizione</h2>
<p>Costituisce violazione ogni evento che comporta, accidentalmente o in modo illecito, la distruzione, perdita, modifica, divulgazione non autorizzata o accesso ai dati personali trattati (es. invio di email al destinatario sbagliato, smarrimento di un dispositivo, accesso abusivo, ransomware, errore di configurazione, perdita di documenti cartacei).</p>
<h2>2. Chi deve segnalare e come</h2>
<p>Chiunque tratti dati per la Società (Amministratore Unico, personale della Società di servizio, fornitori) segnala <strong>senza ritardo e comunque entro 24 ore</strong> dalla scoperta, scrivendo a <strong>{{ $company->email }}</strong> (con copia al referente della Società di servizio e al DPO) e compilando il modulo di segnalazione. Non si attende di avere un quadro completo. In caso di dubbio si segnala.</p>
<h2>3. Fasi</h2>
<table class="table-data">
    <tr><th style="width:5%">#</th><th style="width:22%">Fase</th><th>Attività</th><th style="width:20%">Responsabile / Termine</th></tr>
    <tr><td>1</td><td>Rilevazione e contenimento</td><td>Isolare i sistemi o gli account coinvolti, cambiare le credenziali, bloccare l'accesso, recuperare i dati ove possibile; preservare le evidenze (log, email).</td><td>Chi scopre, con il referente; immediato</td></tr>
    <tr><td>2</td><td>Registrazione</td><td>Annotare nel registro delle violazioni data e ora, natura, dati e interessati coinvolti, cause, misure adottate. Si registra anche ciò che non viene notificato.</td><td>Referente privacy; entro 24 ore</td></tr>
    <tr><td>3</td><td>Valutazione del rischio</td><td>Valutare gravità e probabilità del pregiudizio per gli interessati (natura dei dati, volume, identificabilità, cifratura, categorie vulnerabili, effetti possibili: furto d'identità, frodi, danni reputazionali).</td><td>Titolare con il DPO; entro 48 ore</td></tr>
    <tr><td>4</td><td>Notifica al Garante</td><td>Se il rischio non è improbabile: notifica all'Autorità tramite il servizio online del Garante <strong>entro 72 ore</strong> dalla conoscenza; se in ritardo, motivarlo. Le informazioni possono essere fornite per fasi.</td><td>Titolare (assistito dal DPO); 72 ore</td></tr>
    <tr><td>5</td><td>Comunicazione agli interessati</td><td>Se il rischio è elevato: comunicare in linguaggio semplice natura della violazione, contatti del DPO, conseguenze probabili e misure adottate (art. 34), salvo le eccezioni di legge.</td><td>Titolare; senza ingiustificato ritardo</td></tr>
    <tr><td>6</td><td>Informativa al Mandante</td><td>Se sono coinvolti dati dei clienti del Mandante ({{ $principal->name }}): informarlo senza ritardo, secondo i termini del mandato, per consentirgli la propria notifica.</td><td>Titolare / referente; entro 24 ore</td></tr>
    <tr><td>7</td><td>Chiusura e azioni correttive</td><td>Analisi delle cause, misure per evitare il ripetersi, aggiornamento di registro, policy e formazione; verbale firmato.</td><td>Titolare con DPO; entro 30 giorni</td></tr>
</table>
<h2>4. Responsabili e fornitori</h2>
<p>La Società di servizio e ogni altro responsabile devono avvisare il Titolare <strong>entro 24 ore</strong> da quando vengono a conoscenza di una violazione, fornendo le informazioni disponibili e gli aggiornamenti successivi (art. 33 par. 2). Gli obblighi sono previsti nell'atto di nomina.</p>
<h2>5. Scheda di segnalazione (da compilare)</h2>
<table class="table-data">
    <tr><td style="width:35%">Data/ora scoperta</td><td>&nbsp;</td></tr>
    <tr><td>Segnalante</td><td>&nbsp;</td></tr>
    <tr><td>Descrizione dell'evento</td><td>&nbsp;<br>&nbsp;</td></tr>
    <tr><td>Dati e categorie di interessati coinvolti (numero indicativo)</td><td>&nbsp;</td></tr>
    <tr><td>Misure già adottate</td><td>&nbsp;</td></tr>
    <tr><td>Valutazione rischio (basso / medio / alto)</td><td>&nbsp;</td></tr>
    <tr><td>Notifica al Garante (sì/no, data, protocollo)</td><td>&nbsp;</td></tr>
    <tr><td>Comunicazione agli interessati (sì/no, data)</td><td>&nbsp;</td></tr>
</table>
@include('documents.governance._firma')
@endsection
