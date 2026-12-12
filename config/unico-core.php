<?php

// unicogdpr usa di unico-core solo le routine di supporto (es. CodiceFiscale):
// niente rotte, analisi documenti o invio SharePoint della libreria.
return [
    'routes' => ['enabled' => false],
    'bridge' => ['enabled' => false],
    'documents' => ['analysis' => ['auto' => false]],
    'sharepoint' => ['auto' => false],
    'practice_intake' => ['mail_replies' => false],
];
