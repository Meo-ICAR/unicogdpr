<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Partite IVA importate dalla suite
    |--------------------------------------------------------------------------
    |
    | Il legame tra le societa' della suite e quelle di unicogdpr passa dalla
    | partita IVA. Per ora si importa solo RACES.
    |
    */
    'company_vat_numbers' => ['10282211001'],

    /*
    |--------------------------------------------------------------------------
    | API organigramma di unicooam
    |--------------------------------------------------------------------------
    |
    | Se `url` e' valorizzato, le aree organigramma, agenti e banche di suite:import leggono le
    | persone da GET /api/organigramma, gli agenti da /api/agenti e i mandatari da /api/mandatari (intestazione X-Api-Key) invece che dal
    | database della suite. La chiave sta solo nel .env.
    |
    */
    'organigramma_api' => [
        'url' => env('ORGANIGRAMMA_API_URL'),
        'key' => env('ORGANIGRAMMA_API_KEY'),
        'timeout' => 30,
    ],

    /*
    |--------------------------------------------------------------------------
    | App della suite le cui risorse alimentano i permessi dei ruoli
    |--------------------------------------------------------------------------
    |
    | Solo le risorse suite con questo `app_name` vengono abbinate (per chiave)
    | alle risorse locali; le altre app della suite sono ignorate.
    |
    */
    'resource_app_names' => ['UnicoGDPR'],

];
