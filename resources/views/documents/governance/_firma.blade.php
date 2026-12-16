<table class="signatures-table">
    <tr>
        <td><strong>Il Titolare del trattamento</strong>@include('documents._firma-titolare')<div class="signature-line">{{ $company->name }} &mdash; {{ $legalRepresentative }}</div></td>
        <td><strong>Luogo e data</strong><div class="signature-line">{{ $date->format('d/m/Y') }}</div></td>
    </tr>
</table>
