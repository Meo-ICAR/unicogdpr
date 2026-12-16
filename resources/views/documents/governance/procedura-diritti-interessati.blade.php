@extends('documents.layout')
@section('title', 'Procedura diritti degli interessati - ' . $company->name)
@section('content')
<div class="doc-title-box">
    <div class="doc-title">Procedura per la gestione delle richieste degli interessati</div>
    <div class="doc-subtitle">Esercizio dei diritti - artt. 12-22 GDPR</div>
</div>
@include('documents.governance._intro')
<h2>1. Diritti</h2>
<p>Gli interessati possono chiedere accesso (art. 15), rettifica (16), cancellazione (17), limitazione (18), portabilità (20), opposizione (21), revocare il consenso e non essere sottoposti a decisioni unicamente automatizzate (22). Possono inoltre proporre reclamo al Garante per la protezione dei dati personali.</p>
<h2>2. Canali di ricezione</h2>
<p>Le richieste sono accettate in qualsiasi forma, all'indirizzo <strong>{{ $company->email }}</strong>, alla PEC {{ $company->pec }}, per posta presso la sede o al DPO ({{ $dpo }}). Qualsiasi persona che riceva una richiesta (anche a voce o su altro canale) la inoltra <strong>entro 1 giorno lavorativo</strong> al referente privacy, senza rispondere direttamente. La Società di servizio inoltra al Titolare entro 3 giorni lavorativi le richieste che le giungono.</p>
<h2>3. Fasi e termini</h2>
<table class="table-data">
    <tr><th style="width:5%">#</th><th style="width:22%">Fase</th><th>Attività</th><th style="width:18%">Termine</th></tr>
    <tr><td>1</td><td>Registrazione</td><td>Annotare nel registro delle richieste data di ricezione, richiedente, diritto esercitato, canale; calcolare la scadenza.</td><td>Giorno di ricezione</td></tr>
    <tr><td>2</td><td>Verifica dell'identità</td><td>Accertare l'identità del richiedente (o la delega); chiedere solo i dati strettamente necessari. In caso di dubbio ragionevole, chiedere informazioni aggiuntive (art. 12 par. 6).</td><td>Entro 5 giorni</td></tr>
    <tr><td>3</td><td>Istruttoria</td><td>Individuare i trattamenti e i sistemi coinvolti (registro dei trattamenti); coinvolgere Società di servizio e Mandante. Per i dati dei clienti del Mandante, inoltrargli la richiesta e coordinare la risposta. Il DPO fornisce il parere.</td><td>Entro 15 giorni</td></tr>
    <tr><td>4</td><td>Valutazione di limiti ed esenzioni</td><td>Verificare obblighi di conservazione (es. fiscali), diritti di terzi, richieste manifestamente infondate o eccessive.</td><td>Entro 20 giorni</td></tr>
    <tr><td>5</td><td>Riscontro</td><td>Rispondere per iscritto, in forma concisa e chiara, con i dati o la conferma dell'azione svolta, o motivando il diniego e indicando la facoltà di reclamo al Garante e di ricorso giudiziario.</td><td><strong>Entro 30 giorni</strong> (prorogabile di 2 mesi, con comunicazione motivata entro il primo mese)</td></tr>
    <tr><td>6</td><td>Comunicazione ai destinatari</td><td>Informare i destinatari dei dati di rettifiche, cancellazioni e limitazioni (art. 19).</td><td>Con il riscontro</td></tr>
    <tr><td>7</td><td>Chiusura</td><td>Archiviare copia della richiesta, della risposta e degli atti, per 5 anni.</td><td>Alla chiusura</td></tr>
</table>
<h2>4. Casi particolari</h2>
<ul>
    <li><strong>Opposizione al marketing e revoca del consenso:</strong> accolta senza ritardo; il nominativo è inserito nell'elenco di opposizione e il Mandante ne è informato.</li>
    <li><strong>Cancellazione:</strong> eseguita su tutti i sistemi e, alla prima rotazione utile, sui backup; sono conservati solo i dati che la legge impone di mantenere.</li>
    <li><strong>Richiesta ricevuta da persona non legittimata:</strong> nessun dato è comunicato; si chiede la prova della legittimazione.</li>
    <li><strong>Reclami ricevuti sul servizio:</strong> trattati dal Titolare e comunicati al Mandante secondo il mandato.</li>
</ul>
@include('documents.governance._firma')
@endsection
