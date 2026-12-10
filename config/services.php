<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],
    'microsoft' => [
        'client_id' => env('MICROSOFT_CLIENT_ID'),
        'client_secret' => env('MICROSOFT_CLIENT_SECRET'),
        'redirect' => env('MICROSOFT_REDIRECT_URI'),
        'tenant' => env('MICROSOFT_TENANT_ID', 'common'),
        // Collegamento delle caselle Microsoft 365 (OAuth per IMAP): tenant e app propri, se diversi da quelli del login.
        'mail_tenant' => env('MICROSOFT_MAIL_TENANT'),
        'mail_client_id' => env('MICROSOFT_MAIL_CLIENT_ID'),
        'mail_client_secret' => env('MICROSOFT_MAIL_CLIENT_SECRET'),
        'mail_redirect' => env('MICROSOFT_MAIL_REDIRECT_URI'),
        'proxy' => env('PROXY'),  // Optional, will be used for all requests
    ],
    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI'),
        // Collegamento delle caselle Gmail (OAuth per IMAP): client e indirizzo di ritorno propri, se diversi da quelli del login.
        'mail_client_id' => env('GOOGLE_MAIL_CLIENT_ID'),
        'mail_client_secret' => env('GOOGLE_MAIL_CLIENT_SECRET'),
        'mail_redirect' => env('GOOGLE_MAIL_REDIRECT_URI'),
    ],
    'bpm' => [
        'url' => env('BPM_API_URL', 'https://unicobpm.hassisto.com'), // Il secondo parametro è un fallback
    ],

    // Nomine privacy esposte a unicooam: chiave dedicata.
    'nomine' => [
        'api_key' => env('NOMINE_API_KEY'),
    ],

    // Stato dell'invio delle nomine, letto da unicooam (GET /api/nomine/stato) con la sua chiave dedicata.
    'nomine_stato' => [
        'url' => env('NOMINE_STATO_URL', env('ORGANIGRAMMA_API_URL') ? preg_replace('#(https?://[^/]+).*#', '$1', (string) env('ORGANIGRAMMA_API_URL')) : null),
        'key' => env('NOMINE_STATO_KEY'),
    ],

    // Invio posta con Microsoft Graph (client credentials, permesso Mail.Send limitato alla sola casella indicata).
    'msgraph' => [
        // Per default usa l'app Microsoft già configurata (UnicoOAM) e il tenant della posta di Races.
        'tenant_id' => env('MS_GRAPH_TENANT_ID'),
        'client_id' => env('MS_GRAPH_CLIENT_ID', env('MICROSOFT_CLIENT_ID')),
        'client_secret' => env('MS_GRAPH_CLIENT_SECRET', env('MICROSOFT_CLIENT_SECRET')),
        'mailbox' => env('MS_GRAPH_MAILBOX', 'privacy@races.it'),
        // 'delegated' (default): invia come l'utente della casella, dopo mail:authorize-graph; 'application': client credentials con Mail.Send.
        'mode' => env('MS_GRAPH_MODE', 'delegated'),
        // Scadenza del segreto client (Y-m-d) e destinatario degli avvisi (default: la casella stessa).
        'secret_expires_at' => env('MS_GRAPH_SECRET_EXPIRES'),
        'alert_to' => env('MS_GRAPH_ALERT_TO'),
        // Uno degli indirizzi di ritorno già registrati sull'app (il flusso è da riga di comando: si incolla l'indirizzo di ritorno).
        'redirect_uri' => env('MS_GRAPH_REDIRECT_URI', 'http://localhost:800/admin/oauth/callback/microsoft'),
    ],
];
