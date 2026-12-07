@extends('documents.layout')

@section('title', 'Documento D - Elenco dei sub-responsabili autorizzati - ' . $processor->name)

@section('content')
@php($blank = '________________')
<div class="doc-title-box">
    <div class="doc-title">Documento D — Elenco dei sub-responsabili del trattamento autorizzati</div>
    <div class="doc-subtitle">Allegato all'Atto di nomina — Art. 28, par. 2 e 4 GDPR</div>
</div>
@include('documents._software-parti')
<p>Ai sensi dell'art. 3.1 dell'Atto di Nomina, {{ $company->name }} autorizza il Responsabile ad avvalersi esclusivamente dei seguenti sub-responsabili per le specifiche attività sotto indicate. Qualsiasi variazione è soggetta alla procedura di preavviso scritto di 30 giorni e diritto di opposizione.</p>
<table style="width:100%; border-collapse:collapse;">
    <tr>
        <th style="border:1px solid #999; padding:4px; text-align:left;">Ragione Sociale Sub-responsabile</th>
        <th style="border:1px solid #999; padding:4px; text-align:left;">Servizio Svolto (es. IaaS, Backup, SMS/Email)</th>
        <th style="border:1px solid #999; padding:4px; text-align:left;">Ubicazione Server / Sede Elaborazione</th>
        <th style="border:1px solid #999; padding:4px; text-align:left;">Garanzia Trasferimento Extra-SEE (se applicabile)</th>
    </tr>
    @forelse(($subProcessors ?? []) as $sub)
    <tr>
        <td style="border:1px solid #999; padding:4px;">{{ $sub['name'] }}</td>
        <td style="border:1px solid #999; padding:4px;">{{ $sub['service'] }}</td>
        <td style="border:1px solid #999; padding:4px;">{{ $sub['location'] }}</td>
        <td style="border:1px solid #999; padding:4px;">{{ $sub['guarantee'] ?? 'N/A' }}</td>
    </tr>
    @empty
    <tr>
        <td style="border:1px solid #999; padding:4px; color:#6b7280;"><em>Es. Amazon Web Services EMEA SARL</em></td>
        <td style="border:1px solid #999; padding:4px; color:#6b7280;"><em>Es. Hosting cloud e storage</em></td>
        <td style="border:1px solid #999; padding:4px; color:#6b7280;"><em>Es. Francoforte / Milano (UE)</em></td>
        <td style="border:1px solid #999; padding:4px; color:#6b7280;"><em>N/A - Dati in UE / EU-US DPF</em></td>
    </tr>
    @endforelse
    @foreach(range(1, 5) as $row)
    <tr><td style="border:1px solid #999; padding:10px;">&nbsp;</td><td style="border:1px solid #999;">&nbsp;</td><td style="border:1px solid #999;">&nbsp;</td><td style="border:1px solid #999;">&nbsp;</td></tr>
    @endforeach
</table>
@if($processor->sub_processors_list_url)
<p>Elenco aggiornato pubblicato dal Fornitore: {{ $processor->sub_processors_list_url }}</p>
@endif
<table class="signatures-table" style="page-break-inside: avoid;">
    <tr>
        <td><strong>Per il Titolare del Trattamento</strong><br>{{ $company->name }}<br>Il Legale Rappresentante: {{ $legalRepresentative ?: $blank }}<br>Data: {{ $date->format('d/m/Y') }}@include('documents._firma-titolare')<div class="signature-line">Firma</div></td>
        <td><strong>Per il Responsabile del Trattamento</strong><br>{{ $processor->name }}<br>Il Legale Rappresentante: {{ $processor->legal_representative ?: $blank }}<br>Data: ____/____/________<div class="signature-line">Timbro e firma</div></td>
    </tr>
</table>
@endsection
