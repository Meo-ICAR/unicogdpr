@extends('documents.layout')
@section('title', 'Policy misure tecniche e organizzative - ' . $company->name)
@section('content')
<div class="doc-title-box">
    <div class="doc-title">Policy sulle misure tecniche e organizzative</div>
    <div class="doc-subtitle">Sicurezza, conservazione e cancellazione dei dati - artt. 5, 24, 25 e 32 GDPR</div>
</div>
@include('documents.governance._intro')
<h2>1. Scopo e ambito</h2>
<p>La policy definisce, attua e permette di monitorare le misure con cui {{ $company->name }} tutela i dati personali. Si applica ai trattamenti del registro e a tutti i soggetti che trattano dati per la Società: l'Amministratore Unico e il personale della Società di servizio {{ $outsourcer->name }}, che opera come responsabile del trattamento. La Società non dispone di dipendenti né di infrastrutture proprie: sistemi, postazioni e rete sono quelli messi a disposizione dalla Società di servizio e dai fornitori di servizi in cloud.</p>
<h2>2. Principi</h2>
<ul>
    <li><strong>Minimizzazione:</strong> si raccolgono solo i dati necessari alle pratiche del mandato e agli adempimenti di legge.</li>
    <li><strong>Privilegio minimo:</strong> ogni persona accede solo ai dati che le servono, con credenziali personali.</li>
    <li><strong>Riservatezza:</strong> chi tratta dati è vincolato a riservatezza e ha ricevuto istruzioni scritte.</li>
    <li><strong>Privacy by design e by default:</strong> ogni nuovo strumento o processo è valutato prima dell'avvio.</li>
</ul>
<h2>3. Misure tecniche</h2>
<table class="table-data">
    <tr><th style="width:26%">Area</th><th>Misura</th></tr>
    <tr><td>Controllo accessi</td><td>Account nominativi; autenticazione a più fattori sui servizi cloud e di posta; password robuste e non condivise; revoca immediata alla cessazione dell'incarico.</td></tr>
    <tr><td>Postazioni e dispositivi</td><td>Sistemi aggiornati, antimalware, cifratura del disco, blocco automatico dello schermo; divieto di salvare dati su supporti personali.</td></tr>
    <tr><td>Rete e posta</td><td>Firewall e filtri antispam/antiphishing; posta cifrata in transito; divieto di inviare dati particolari senza protezione.</td></tr>
    <tr><td>Cifratura</td><td>Cifratura in transito (TLS) e a riposo per archivi e backup.</td></tr>
    <tr><td>Log e tracciabilità</td><td>Registrazione degli accessi ai sistemi, conservata per 12 mesi e consultata solo in caso di incidente o verifica.</td></tr>
    <tr><td>Backup e continuità</td><td>Copie periodiche cifrate, ripristino provato almeno una volta l'anno.</td></tr>
    <tr><td>Gestione vulnerabilità</td><td>Aggiornamenti di sicurezza applicati con regolarità; software non più supportato dismesso.</td></tr>
</table>
<h2>4. Misure organizzative</h2>
<ul>
    <li>Ruoli e responsabilità definiti nel Modello organizzativo; nomina del responsabile ex art. 28 e istruzioni alle persone autorizzate.</li>
    <li>Scrivania e schermo puliti; documenti cartacei, se presenti, in armadi chiusi e distrutti con distruggidocumenti.</li>
    <li>Formazione iniziale e periodica in materia di protezione dei dati, con registrazione.</li>
    <li>Valutazione preventiva dei fornitori e verifica periodica (procedura "Valutazione dei responsabili").</li>
    <li>Gestione delle violazioni e delle richieste degli interessati secondo le rispettive procedure.</li>
</ul>
<h2>5. Conservazione e cancellazione</h2>
<table class="table-data">
    <tr><th>Categoria</th><th>Conservazione</th><th>Fine ciclo</th></tr>
    <tr><td>Dati di clienti e prospect acquisiti per il mandato</td><td>Per la durata del mandato e secondo le istruzioni del Mandante; proposte non concluse non oltre 12 mesi</td><td>Cancellazione o restituzione al Mandante</td></tr>
    <tr><td>Documentazione contabile e fiscale</td><td>10 anni (art. 2220 c.c.)</td><td>Cancellazione sicura</td></tr>
    <tr><td>Contratti con fornitori e mandanti</td><td>Durata del rapporto + 10 anni</td><td>Cancellazione sicura</td></tr>
    <tr><td>Richieste degli interessati e registro violazioni</td><td>5 anni dalla chiusura</td><td>Cancellazione sicura</td></tr>
    <tr><td>Log di accesso</td><td>12 mesi</td><td>Sovrascrittura automatica</td></tr>
</table>
<p>La Società di servizio verifica almeno ogni sei mesi il rispetto dei termini, cancella o rende anonimi i dati scaduti (con eliminazione anche dalle copie di backup alla prima rotazione utile) e ne dà evidenza al Titolare. Supporti dismessi sono distrutti o resi illeggibili.</p>
<h2>6. Monitoraggio e riesame</h2>
<p>L'efficacia delle misure è verificata almeno una volta l'anno (revisione degli accessi, test di ripristino, controllo dei termini di conservazione, esame di incidenti e richieste). Esiti e azioni correttive sono riportati in un verbale firmato dall'Amministratore Unico, con il parere del DPO.</p>
@include('documents.governance._firma')
@endsection
