@extends('documents.layout')

@section('title', 'Questionario di due diligence privacy fornitore - ' . $processor->name)

@section('content')
<div class="doc-title-box">
    <div class="doc-title">Questionario di due diligence privacy fornitore</div>
    <div class="doc-subtitle">Art. 28 par. 1 GDPR - garanzie sufficienti</div>
</div>
<p>
    <strong>Titolare:</strong> {{ $company->name }}, P.IVA {{ $company->vat_number ?? 'N/D' }}@if($company->address), sede in {{ $company->address }}@endif<br>
    <strong>Fornitore:</strong> {{ $processor->name }}{{ filled($processor->vat_number) ? ', P.IVA/C.F. '.$processor->vat_number : '' }}@if($processor->address), sede in {{ $processor->address }}@endif<br>
    @if($processor->eu_representative)<strong>Rappresentante nell'Unione (art. 27 GDPR):</strong> {{ $processor->eu_representative }}<br>@endif
    <strong>Servizio:</strong> {{ $processor->processing_description ?? 'N/D' }}<br>
    <strong>Data:</strong> {{ $date->format('d/m/Y') }}
</p>
<p>Il fornitore compila il questionario e lo restituisce firmato, allegando le evidenze richieste.</p>
@foreach($sections as $title => $questions)
<h2>{{ $loop->iteration }}. {{ $title }}</h2>
<table style="width:100%; border-collapse:collapse;">
    @foreach($questions as $question)
    <tr>
        <td style="width:55%; border:1px solid #999; padding:4px;">{{ $question }}</td>
        <td style="border:1px solid #999; padding:4px;">&nbsp;</td>
    </tr>
    @endforeach
</table>
@endforeach
<table class="signatures-table">
    <tr>
        <td><strong>Compilato da (nome e ruolo):</strong><div class="signature-line">&nbsp;</div></td>
        <td><strong>Firma del legale rappresentante del fornitore:</strong><div class="signature-line">{{ $processor->name }}</div></td>
    </tr>
    <tr>
        <td colspan="2"><strong>Per il Titolare, per ricezione:</strong>@include('documents._firma-titolare')<div class="signature-line">{{ $company->name }}@if($legalRepresentative) &mdash; {{ $legalRepresentative }}@endif</div></td>
    </tr>
</table>
@endsection
