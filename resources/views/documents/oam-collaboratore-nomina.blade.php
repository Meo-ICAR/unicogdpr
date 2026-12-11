@extends('documents.layout')

@section('title', 'Documento B - Atto di nomina a Responsabile del trattamento (collaboratore OAM) - ' . $processor->name)

@section('content')
@php($blank = '________________')
<div class="doc-title-box">
    <div class="doc-title">Documento B — Atto di nomina a Responsabile del trattamento ex Art. 28 GDPR (Collaboratore rete OAM)</div>
    <div class="doc-subtitle">Accordo vincolante ai sensi dell'Art. 28, par. 3 Reg. (UE) 2016/679 collegato al Contratto di Collaborazione ex Art. 128-novies TUB</div>
</div>
<p><strong>TRA:</strong> <strong>{{ $company->name }}</strong>, con sede legale in {{ $company->address ?: $blank }}, C.F. e P.IVA {{ $company->vat_number ?: $blank }}, iscritta all'Elenco dei Mediatori Creditizi tenuto dall'OAM{{ $company->pec ? ', PEC '.$company->pec : '' }}, Email DPO: {{ $company->email_referee ?: $blank }}, in persona del Legale Rappresentante pro tempore {{ $legalRepresentative ?: $blank }} (di seguito, il "Preponente" o il "Titolare");</p>
<p><strong>E:</strong> <strong>{{ $processor->name }}</strong>, con domicilio/sede in {{ $processor->address ?: $blank }}{{ filled($processor->vat_number) ? ', C.F. / P.IVA '.$processor->vat_number : '' }}, iscritto nella Sezione Collaboratori dell'Elenco tenuto dall'OAM{{ filled($processor->pec) ? ', PEC '.$processor->pec : '' }} (di seguito, il "Collaboratore OAM" o il "Responsabile").</p>
<p>Premesso che: (a) tra le Parti intercorre un contratto di collaborazione/agenzia ai sensi dell'art. 128-<em>novies</em> del D.Lgs. 385/1993 (TUB) e del D.Lgs. 141/2010 avente ad oggetto l'attività di promozione e collocamento di contratti di finanziamento (mutui, prestiti personali, cessione del quinto/delegazione di pagamento) e prodotti assicurativi connessi esclusivamente per conto di {{ $company->name }}; (b) nello svolgimento di tale incarico, il Collaboratore OAM raccoglie presso la clientela, riceve tramite assegnazione dal Titolare (inclusi eventuali lead commerciali) e tratta dati personali anagrafici, reddituali, finanziari e particolari/giudiziari di titolarità esclusiva del Titolare; (c) ai sensi dell'art. 28 GDPR, il Titolare intende formalizzare la nomina del Collaboratore OAM quale Responsabile del trattamento unitamente alle Istruzioni Documentate (Documento C); tutto ciò premesso, le Parti convengono e stipulano quanto segue.</p>

<h2>Art. 1 — Nomina ex Art. 28 GDPR, Oggetto e Durata</h2>
<p><strong>1.1 Nomina a Responsabile del Trattamento:</strong> Il Titolare nomina il Collaboratore OAM quale Responsabile del trattamento dei dati personali ai sensi dell'art. 28 Reg. (UE) 2016/679 relativamente a tutti i dati personali di potenziali clienti (lead), clienti richiedenti finanziamento, garanti/coobbligati e terzi trattati in nome e per conto del Titolare nell'esecuzione del rapporto di collaborazione OAM.</p>
<p><strong>1.2 Titolarità esclusiva dei dati e divieto di utilizzo proprio:</strong> Tutti i dati personali raccolti dal Collaboratore OAM presso la clientela o ricevuti dal Titolare sono di esclusiva titolarità del Titolare. È fatto espresso divieto al Collaboratore OAM di costituire banche dati autonome, duplicare anagrafiche per finalità proprie o di terzi, o contattare i clienti per prodotti/servizi estranei al mandato.</p>
<p><strong>1.3 Durata e gratuità:</strong> Il presente Atto è efficace per tutta la durata del contratto di collaborazione OAM e fino alla completa restituzione o cancellazione certificata dei dati detenuti per conto del Titolare. L'adempimento degli obblighi del presente Atto è integralmente ricompreso nel trattamento provvigionale già pattuito nel contratto di collaborazione.</p>

<h2>Art. 2 — Obblighi del Collaboratore OAM quale Responsabile (Art. 28, par. 3 GDPR)</h2>
<p><strong>2.1 Istruzioni documentate e consegna dell'Informativa Privacy:</strong> Il Responsabile tratta i dati personali esclusivamente su istruzione documentata del Titolare (contenuta nel presente Atto, nel Documento C e nelle circolari operative/compliance). In particolare, il Responsabile si obbliga a consegnare preventivamente a ciascun interessato l'Informativa Privacy ex artt. 13 e 14 GDPR del Titolare e a raccogliere i relativi consensi sottoscritti su modulistica ufficiale prima di trasmettere la pratica al Back-Office.</p>
<p><strong>2.2 Riservatezza e personale autorizzato (Art. 29 GDPR):</strong> Il Responsabile mantiene il più rigoroso segreto professionale sui dati dei clienti e garantisce che eventuali dipendenti o addetti amministrativi della propria struttura/punto operativo che accedono ai dati siano formalmente designati per iscritto ex art. 29 GDPR, adeguatamente istruiti e vincolati alla riservatezza anche dopo la cessazione del rapporto.</p>
<p><strong>2.3 Sicurezza del trattamento (Art. 32 GDPR):</strong> Il Responsabile adotta tutte le misure tecniche e organizzative idonee a garantire un livello di sicurezza adeguato al rischio (protezione e cifratura dei dispositivi informatici, autenticazione forte 2FA sugli accessi ai sistemi del Titolare, custodia in armadi chiusi a chiave dei fascicoli cartacei, trasmissione sicura dei documenti) come dettagliato nel Documento C.</p>
<p><strong>2.4 Divieto di sub-responsabili e cessione dati (Art. 28, parr. 2 e 4 GDPR):</strong> Nel rispetto del vincolo di monomandato e della normativa OAM, il Responsabile non può avvalersi di sub-agenti, segnalatori non censiti o altri responsabili del trattamento (sub-responsabili) né comunicare o cedere dati di clienti o lead a terzi senza previa autorizzazione scritta del Titolare.</p>
<p><strong>2.5 Assistenza al Titolare (Artt. 15–22 e 32–36 GDPR):</strong> Il Responsabile trasmette immediatamente al DPO del Titolare ({{ $company->email_referee ?: $blank }}) qualsiasi richiesta di esercizio dei diritti privacy (accesso, rettifica, cancellazione, revoca del consenso o opposizione al marketing) avanzata da clienti o contatti commerciali e collabora tempestivamente alla relativa evasione.</p>
<p><strong>2.6 Notifica tempestiva di Data Breach (entro 24 ore):</strong> Il Responsabile informa il Titolare e il DPO senza ingiustificato ritardo — e comunque entro e non oltre <strong>24 (ventiquattro) ore</strong> dal momento in cui ne viene a conoscenza — di ogni violazione dei dati personali o incidente di sicurezza (inclusi furto o smarrimento di PC, smartphone, tablet, borse/fascicoli cartacei, documenti d'identità o compromissione delle credenziali aziendali), secondo le modalità indicate nel Documento C.</p>
<p><strong>2.7 Cessazione della collaborazione o cancellazione dall'Elenco OAM:</strong> In caso di cessazione del contratto di collaborazione per qualsiasi causa (recesso, risoluzione o cancellazione/sospensione dall'Elenco OAM), il Responsabile riconsegna immediatamente al Titolare tutti i fascicoli cartacei e i dispositivi/materiali aziendali, provvedendo alla cancellazione irreversibile di ogni dato, documento o copia digitale dai propri dispositivi e rilasciando attestazione scritta entro <strong>5 (cinque) giorni</strong>.</p>

<h2>Art. 3 — Controlli, Verifiche e Responsabilità</h2>
<p><strong>3.1 Verifiche e audit:</strong> Il Responsabile consente al Titolare, al suo DPO, alle funzioni di controllo interno e alle Autorità di Vigilanza (OAM, Garante Privacy, Banca d'Italia) di effettuare verifiche documentali o ispezioni presso i propri uffici/punti operativi per accertare il rispetto del presente Atto e del Documento C.</p>
<p><strong>3.2 Responsabilità e manleva:</strong> Il Responsabile risponde ai sensi dell'art. 82 GDPR dei danni causati da trattamenti effettuati in violazione del GDPR o in difformità dalle istruzioni impartite dal Titolare, manlevando il Titolare da ogni sanzione o pretesa risarcitoria derivante da raccolte illecite di dati, omessa consegna dell'informativa privacy o smarrimento colposo di documentazione dei clienti.</p>

@if(!empty($specialClauses))
<h2>Art. 3 bis — Clausole particolari</h2>
@foreach($specialClauses as $clause)
<p>{{ $clause }}</p>
@endforeach
@endif

<h2>Art. 4 — Sottoscrizione delle Parti</h2>
<table class="signatures-table" style="page-break-inside: avoid;">
    <tr>
        <td><strong>Il Preponente / Titolare del Trattamento</strong><br>Società: {{ $company->name }}<br>Il Legale Rappresentante: {{ $legalRepresentative ?: $blank }}<br>@include('documents._firma-titolare')<div class="signature-line">Timbro e firma del Titolare del Trattamento</div></td>
        <td><strong>Il Collaboratore OAM / Responsabile del Trattamento</strong><br>Il Collaboratore OAM: {{ $processor->name }}<br>Luogo e Data: ____________, ____/____/________<div class="signature-line">Timbro e firma per accettazione del Responsabile</div></td>
    </tr>
</table>
@endsection
