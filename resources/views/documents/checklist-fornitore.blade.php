@extends('documents.layout')

@section('title', 'Checklist documentale fornitore - ' . $processor->name)

@section('content')
<div class="doc-title-box">
    <div class="doc-title">Checklist documentale fornitore</div>
    <div class="doc-subtitle">Documenti attesi dal plico «Fornitori-Privacy»</div>
</div>
<p>
    <strong>Titolare:</strong> {{ $company->name }}, P.IVA {{ $company->vat_number ?? 'N/D' }}@if($company->address), sede in {{ $company->address }}@endif<br>
    <strong>Fornitore:</strong> {{ $processor->name }}{{ filled($processor->vat_number) ? ', P.IVA/C.F. '.$processor->vat_number : '' }}@if($processor->address), sede in {{ $processor->address }}@endif<br>
    <strong>Servizio:</strong> {{ $processor->processing_description ?? 'N/D' }}<br>
    <strong>Data:</strong> {{ $date->format('d/m/Y') }}
</p>
<p>Stato al {{ $date->format('d/m/Y') }}: <strong>{{ $summary['filed'] }}/{{ $summary['total'] }}</strong> documenti obbligatori agli atti.</p>
<table style="width:100%; border-collapse:collapse;">
    <tr>
        <th style="border:1px solid #999; padding:4px;">Documento</th>
        <th style="border:1px solid #999; padding:4px;">Quando serve</th>
        <th style="border:1px solid #999; padding:4px;">Obbligo</th>
        <th style="border:1px solid #999; padding:4px;">Stato</th>
    </tr>
    @foreach($rows as $row)
    <tr>
        <td style="border:1px solid #999; padding:4px;">{{ $row['name'] }}</td>
        <td style="border:1px solid #999; padding:4px;">{{ $phases[$row['phase']] ?? 'Sempre' }}</td>
        <td style="border:1px solid #999; padding:4px;">{{ $row['required'] ? 'Obbligatorio' : 'Se applicabile' }}</td>
        <td style="border:1px solid #999; padding:4px;">{{ $row['present'] ? 'Agli atti' : 'Da acquisire' }}</td>
    </tr>
    @endforeach
</table>
@endsection
