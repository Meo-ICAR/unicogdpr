@extends('documents.layout')

@section('title', 'Documento B - Atto di nomina a Responsabile del trattamento (software SaaS) - ' . $processor->name)

@section('content')
@php($blank = '________________')
<div class="doc-title-box">
    <div class="doc-title">Documento B — Atto di nomina a Responsabile del trattamento dei dati personali</div>
    <div class="doc-subtitle">Accordo sul trattamento dei dati (DPA) — Art. 28, par. 3 Reg. (UE) 2016/679</div>
</div>
<p>
    <strong>TRA:</strong> <strong>{{ $company->name }}</strong>, con sede legale in {{ $company->address ?: $blank }}, C.F. e P.IVA {{ $company->vat_number ?: $blank }}, iscritta all'Elenco dei Mediatori Creditizi tenuto dall'OAM, in persona del legale rappresentante pro tempore {{ $legalRepresentative ?: $blank }} (di seguito, il "Titolare")
</p>
<p>
    <strong>E:</strong> <strong>{{ $processor->name }}</strong>, con sede legale in {{ $processor->address ?: $blank }}{{ filled($processor->vat_number) ? ', C.F. e P.IVA '.$processor->vat_number : '' }}, in persona del legale rappresentante pro tempore {{ $processor->legal_representative ?: $blank }}@if($processor->dpo_contact), DPO / referente privacy {{ $processor->dpo_contact }}@endif (di seguito, il "Responsabile")
</p>
<p><strong>Contratto Principale di riferimento:</strong> {{ $contractRef }}, avente ad oggetto la fornitura del software {{ $softwareName }} (di seguito, il "Contratto").</p>
<p>Premesso che: (a) il Titolare svolge attività di mediazione creditizia ai sensi dell'art. 128-sexies D.Lgs. 385/1993 (TUB) ed è soggetto alla vigilanza dell'OAM e agli obblighi antiriciclaggio di cui al D.Lgs. 231/2007; (b) l'esecuzione del Contratto comporta il trattamento di dati personali per conto del Titolare; (c) all'esito della due diligence preventiva (Documento A), il Titolare ha ritenuto che il Responsabile presenti garanzie sufficienti per mettere in atto misure tecniche e organizzative adeguate ai sensi dell'art. 28, par. 1 GDPR; tutto ciò premesso, le Parti convengono quanto segue.</p>

<h2>Art. 1 — Nomina, Oggetto e Durata</h2>
<p>1.1 Il Titolare nomina {{ $processor->name }} quale Responsabile del trattamento ai sensi dell'art. 28 GDPR per tutte le operazioni di trattamento di dati personali necessarie all'esecuzione del Contratto, come dettagliate nell'Allegato Istruzioni Documentate (Documento C).</p>
<p>1.2 La presente nomina ha efficacia dalla data di sottoscrizione e resta valida per l'intera durata del Contratto (inclusi eventuali rinnovi o proroghe) e, successivamente alla cessazione, fino al completamento delle operazioni di restituzione e cancellazione definitiva dei dati. La nomina non comporta alcun onere economico aggiuntivo a carico del Titolare rispetto al corrispettivo pattuito nel Contratto.</p>

<h2>Art. 2 — Obblighi Generali del Responsabile</h2>
<p>Il Responsabile si impegna a:</p>
<ol>
    <li><strong>Istruzioni documentate:</strong> trattare i dati personali esclusivamente per le finalità strettamente necessarie all'erogazione del servizio software e secondo le istruzioni documentate impartite dal Titolare (Documento C), anche in caso di trasferimento di dati verso un Paese terzo o un'organizzazione internazionale. Il Responsabile informa immediatamente il Titolare qualora ritenga che un'istruzione violi il GDPR o altre disposizioni nazionali o dell'Unione relative alla protezione dei dati;</li>
    <li><strong>Riservatezza del personale:</strong> garantire che tutte le persone autorizzate al trattamento (dipendenti, collaboratori, tecnici) siano state formalmente istruite, formate in materia di protezione dei dati e vincolate da un obbligo legale o contrattuale di riservatezza;</li>
    <li><strong>Sicurezza del trattamento (art. 32 GDPR):</strong> adottare e mantenere costantemente aggiornate tutte le misure tecniche e organizzative idonee a garantire un livello di sicurezza adeguato al rischio connesso alla natura finanziaria, reddituale e particolare dei dati trattati nell'attività di mediazione creditizia;</li>
    <li><strong>Amministratori di Sistema:</strong> ottemperare integralmente alle prescrizioni del Provvedimento del Garante per la protezione dei dati personali del 27 novembre 2008 (e s.m.i.) per il proprio personale tecnico che opera con privilegi di amministratore sui sistemi, sui database o sulle infrastrutture che ospitano i dati del Titolare, provvedendo alla loro designazione formale, alla verifica periodica dell'operato e alla registrazione inalterabile dei relativi access log per almeno 6 (sei) mesi, mettendoli a disposizione del Titolare su semplice richiesta;</li>
    <li><strong>Assistenza al Titolare (artt. 32–36 GDPR e diritti degli interessati):</strong> assistere tempestivamente il Titolare con misure tecniche e organizzative adeguate al fine di soddisfare l'obbligo di dare seguito alle richieste per l'esercizio dei diritti degli interessati (artt. 15–22 GDPR), nonché garantire piena collaborazione nell'adempimento degli obblighi in materia di sicurezza (art. 32), notifica e comunicazione delle violazioni (artt. 33–34), valutazione d'impatto sulla protezione dei dati — DPIA (art. 35) e consultazione preventiva (art. 36), fornendo la documentazione tecnica dell'architettura software necessaria alla redazione della DPIA;</li>
    <li><strong>Gestione delle violazioni dei dati personali (Data Breach):</strong> informare il Titolare senza ingiustificato ritardo, e comunque entro e non oltre 24 (ventiquattro) ore dal momento in cui ne è venuto a conoscenza, di ogni violazione di sicurezza che comporti accidentalmente o in modo illecito la distruzione, la perdita, la modifica, la divulgazione non autorizzata o l'accesso ai dati personali trattati, trasmettendo tutte le informazioni richieste dall'art. 33, par. 3 GDPR ai recapiti indicati nel Documento C e collaborando alle attività di contenimento e rimedio;</li>
    <li><strong>Registro dei trattamenti (art. 30, par. 2 GDPR):</strong> tenere e mantenere aggiornato in forma scritta (anche elettronica) il registro di tutte le categorie di attività relative al trattamento svolte per conto del Titolare, esibendolo a quest'ultimo o all'Autorità di controllo su richiesta;</li>
    <li><strong>Cessazione del trattamento:</strong> al termine del Contratto, o in qualsiasi momento su richiesta scritta del Titolare, restituire integralmente tutti i dati personali e i documenti caricati nel software in formato aperto e strutturato, provvedendo successivamente alla cancellazione definitiva di ogni copia esistente (inclusi i backup nei termini massimi fissati dal Documento C) e rilasciando formale attestazione scritta di avvenuta distruzione, salvo che il diritto dell'Unione o dello Stato membro ne preveda la conservazione.</li>
</ol>

<h2>Art. 3 — Sub-responsabili del Trattamento e Trasferimenti Extra-SEE</h2>
<p>3.1 Il Titolare conferisce al Responsabile un'autorizzazione scritta generale a ricorrere agli altri responsabili del trattamento (sub-responsabili) espressamente elencati nel Documento D allegato al presente atto, per i soli servizi e nelle sedi ivi indicate.</p>
<p>3.2 Il Responsabile si impegna a informare per iscritto il Titolare di qualsiasi prevista aggiunta o sostituzione di sub-responsabili con un preavviso minimo di 30 (trenta) giorni solari, fornendo i dettagli sul servizio affidato, la localizzazione dei dati e le garanzie di conformità GDPR. Il Titolare ha diritto di opporsi per giustificati motivi legati alla protezione dei dati entro 15 (quindici) giorni dalla ricezione della comunicazione. Qualora il Responsabile intenda comunque procedere nonostante l'opposizione motivata, il Titolare avrà facoltà di recedere immediatamente dal Contratto senza alcuna penale né onere, con diritto alla restituzione pro-rata degli eventuali canoni anticipati non goduti.</p>
<p>3.3 Il Responsabile impone a ciascun sub-responsabile, mediante contratto o altro atto giuridico vincolante, i medesimi obblighi in materia di protezione dei dati contenuti nel presente Atto e nelle Istruzioni, conservando nei confronti del Titolare l'intera responsabilità dell'adempimento degli obblighi del sub-responsabile (art. 28, par. 4 GDPR).</p>
<p>3.4 È vietato qualsiasi trasferimento di dati personali verso Paesi situati al di fuori dello Spazio Economico Europeo (SEE) — ivi incluso l'accesso remoto per attività di manutenzione o supporto tecnico — in assenza di preventiva autorizzazione scritta del Titolare e dell'adozione di una delle condizioni di liceità previste dal Capo V del GDPR (decisione di adeguatezza ex art. 45, EU-US Data Privacy Framework o Clausole Contrattuali Tipo ex art. 46 corredate da Transfer Impact Assessment).</p>

<h2>Art. 4 — Verifiche, Audit e Poteri delle Autorità di Vigilanza</h2>
<p>4.1 Il Responsabile mette a disposizione del Titolare e del suo DPO tutte le informazioni necessarie per dimostrare il rispetto degli obblighi di cui all'art. 28 GDPR e consente e contribuisce alle attività di revisione, comprese le ispezioni, realizzate dal Titolare o da un altro soggetto da questi incaricato, con preavviso di almeno 10 (dieci) giorni lavorativi, ovvero senza preavviso in caso di grave incidente di sicurezza o data breach.</p>
<p>4.2 Tenuto conto della qualifica di mediatore creditizio vigilato del Titolare, il Responsabile riconosce e accetta che analoghi poteri di accesso, verifica e ispezione possano essere esercitati direttamente dal Garante per la protezione dei dati personali, dall'OAM (Organismo Agenti e Mediatori), dalla Banca d'Italia, dall'UIF nonché, limitatamente ai trattamenti connessi alle rispettive pratiche istruttorie e ove previsto dalle convenzioni distributive, dagli organi di controllo interno delle Banche e degli Intermediari Finanziari mandanti.</p>

<h2>Art. 5 — Responsabilità, Manleva e Clausola Risolutiva</h2>
<p>5.1 Il Responsabile risponde dei danni causati dal trattamento qualora non abbia adempiuto agli obblighi del GDPR specificamente diretti ai responsabili o abbia agito in modo difforme o contrario rispetto alle legittime istruzioni del Titolare (art. 82, par. 2 GDPR), obbligandosi a manlevare e tenere indenne il Titolare da ogni pregiudizio, sanzione o richiesta risarcitoria derivante da proprio inadempimento.</p>
<p>5.2 La violazione grave o reiterata degli obblighi previsti dal presente Atto e dalle Istruzioni Documentate costituisce grave inadempimento contrattuale e legittima il Titolare a risolvere di diritto il Contratto ai sensi dell'art. 1456 c.c., fatto salvo il risarcimento del maggior danno.</p>
<p>5.3 Per quanto non espressamente disciplinato, si applicano il GDPR, il D.Lgs. 196/2003 (Codice Privacy) come modificato dal D.Lgs. 101/2018 e le disposizioni del Contratto, prevalendo in caso di contrasto le clausole del presente Atto in materia di protezione dei dati personali.</p>

<table class="signatures-table" style="page-break-inside: avoid;">
    <tr>
        <td><strong>Per il Titolare del Trattamento</strong><br>{{ $company->name }}<br>Il Legale Rappresentante: {{ $legalRepresentative ?: $blank }}<br>Luogo e Data: ______________, {{ $date->format('d/m/Y') }}@include('documents._firma-titolare')<div class="signature-line">Firma</div></td>
        <td><strong>Per accettazione, il Responsabile del Trattamento</strong><br>{{ $processor->name }}<br>Il Legale Rappresentante: {{ $processor->legal_representative ?: $blank }}<br>Luogo e Data: ______________, ____/____/________<div class="signature-line">Timbro e firma</div></td>
    </tr>
</table>
@endsection
