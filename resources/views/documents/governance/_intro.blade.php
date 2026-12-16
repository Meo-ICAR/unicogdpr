<p>
    <strong>Titolare del trattamento:</strong> {{ $company->name }}, P.IVA/C.F. {{ $company->vat_number }}, sede legale in {{ $company->address }}@if($company->pec), PEC {{ $company->pec }}@endif<br>
    <strong>Rappresentante legale:</strong> {{ $legalRepresentative }}, Amministratore Unico<br>
    <strong>Contatto privacy:</strong> {{ $company->email }}<br>
    <strong>Versione:</strong> 1.0 del {{ $date->format('d/m/Y') }} &mdash; revisione annuale o a ogni modifica rilevante
</p>
