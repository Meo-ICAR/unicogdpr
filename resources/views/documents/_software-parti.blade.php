@php
    $blank = '________________';
    $vat = fn ($v) => filled($v) ? $v : $blank;
@endphp
<p>
    <strong>Titolare del Trattamento:</strong> {{ $company->name }}, P.IVA {{ $vat($company->vat_number) }}@if($company->address), con sede legale in {{ $company->address }}@endif<br>
    <strong>Società Fornitrice:</strong> {{ $processor->name }}{{ filled($processor->vat_number) ? ', P.IVA / C.F. '.$processor->vat_number : '' }}, sede legale: {{ $processor->address ?: $blank }}@if($processor->legal_representative), legale rappresentante: {{ $processor->legal_representative }}@endif@if($processor->dpo_contact)<br>
    <strong>DPO / referente privacy del Fornitore:</strong> {{ $processor->dpo_contact }}@endif<br>
    <strong>Software / Servizio:</strong> {{ $softwareName }}<br>
    <strong>Riferimento contratto:</strong> {{ $contractRef }}
</p>
