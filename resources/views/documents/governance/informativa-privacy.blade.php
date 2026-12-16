@extends('documents.layout')
@section('title', 'Informativa privacy - ' . $company->name)
@section('content')
<div class="doc-title-box">
    <div class="doc-title">Informativa sul trattamento dei dati personali</div>
    <div class="doc-subtitle">Artt. 13 e 14 Reg. UE 2016/679 - clienti e potenziali clienti, contatti, fornitori</div>
</div>
<h2>1. Titolare del trattamento</h2>
<p>{{ $company->name }}, P.IVA/C.F. {{ $company->vat_number }}, sede legale in {{ $company->address }}, PEC {{ $company->pec }}, email {{ $company->email }} (di seguito "Titolare"). Il Titolare agisce come procacciatore d'affari di {{ $principal->name }}@if($principal->address), con sede in {{ $principal->address }}@endif: per i dati raccolti per promuovere e raccogliere proposte di contratto di tale società, il Titolare tratta i dati per conto e secondo le istruzioni del Mandante, che è titolare autonomo del trattamento per la conclusione e l'esecuzione del contratto e fornisce la propria informativa.</p>
<h2>2. Responsabile della protezione dei dati (DPO)</h2>
<p>{{ $dpo }}. Contatto per i diritti degli interessati: {{ $company->email }}.</p>
<h2>3. Finalità, basi giuridiche e conservazione</h2>
<table class="table-data">
    <tr><th>Finalità</th><th>Base giuridica</th><th>Conservazione</th></tr>
    <tr><td>Promozione dell'offerta del Mandante e raccolta delle proposte di contratto richieste dall'interessato</td><td>Misure precontrattuali su richiesta dell'interessato (art. 6.1.b); consenso per eventuali contatti promozionali (art. 6.1.a)</td><td>Per la durata del mandato e secondo le istruzioni del Mandante; proposte non concluse non oltre 12 mesi</td></tr>
    <tr><td>Adempimenti amministrativi, contabili e fiscali</td><td>Obbligo legale (art. 6.1.c)</td><td>10 anni</td></tr>
    <tr><td>Riscontro a richieste, reclami e gestione dei contatti</td><td>Legittimo interesse (art. 6.1.f) e obbligo legale</td><td>Fino a chiusura della pratica + 5 anni</td></tr>
    <tr><td>Gestione dei rapporti con fornitori e collaboratori</td><td>Contratto (art. 6.1.b)</td><td>Durata del rapporto + 10 anni</td></tr>
    <tr><td>Sicurezza informatica e tutela dei diritti in sede giudiziaria</td><td>Legittimo interesse (art. 6.1.f)</td><td>Log: 12 mesi; contenzioso: fino alla definizione</td></tr>
</table>
<h2>4. Dati trattati e fonte</h2>
<p>Dati anagrafici e di contatto, dati relativi alla fornitura (es. punto di fornitura, consumi, dati contrattuali) e, ove necessario per il mandato, estremi di documenti di identità. I dati sono forniti dall'interessato o dal Mandante. Il conferimento è necessario per dare seguito alla richiesta; senza di esso non è possibile procedere. Non sono trattati dati particolari.</p>
<h2>5. Destinatari</h2>
<p>I dati sono trattati dall'Amministratore Unico e dalle persone autorizzate della Società di servizio {{ $outsourcer->name }} (responsabile del trattamento), dal Mandante {{ $principal->name }}, da fornitori di servizi informatici e di posta, da consulenti e professionisti, da autorità pubbliche ove previsto. I dati non sono diffusi né ceduti a terzi per loro finalità.</p>
<h2>6. Trasferimenti extra SEE</h2>
<p>I dati non sono trasferiti fuori dallo Spazio economico europeo. Ove i fornitori di servizi cloud lo comportino, il trasferimento avviene solo con decisione di adeguatezza o clausole contrattuali standard.</p>
<h2>7. Diritti</h2>
<p>L'interessato può chiedere accesso, rettifica, cancellazione, limitazione, portabilità, opporsi al trattamento e revocare il consenso in qualsiasi momento, scrivendo a {{ $company->email }}. Il riscontro è fornito entro 30 giorni. L'interessato può proporre reclamo al Garante per la protezione dei dati personali (www.garanteprivacy.it).</p>
<p><em>Data di aggiornamento: {{ $date->format('d/m/Y') }}.</em></p>
@endsection
