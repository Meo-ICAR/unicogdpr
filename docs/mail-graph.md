# Invio email con Microsoft Graph (casella privacy@races.it)

La casella ha MFA e non ammette password per app, quindi l'invio non usa SMTP: il mailer `msgraph` chiama
`POST /users/{casella}/sendMail` di Microsoft Graph con OAuth2 client credentials.

## Variabili (solo nel `.env` del server, mai nel repository)

| Variabile | Contenuto |
|---|---|
| `MS_GRAPH_TENANT_ID` | ID tenant Microsoft Entra |
| `MS_GRAPH_CLIENT_ID` | ID applicazione «UnicoGDPR Mailer» |
| `MS_GRAPH_CLIENT_SECRET` | segreto client (ha una scadenza) |
| `MS_GRAPH_MAILBOX` | casella mittente, `privacy@races.it` |

Il mailer non è quello predefinito: `MAIL_MAILER` resta invariato, così le altre email dell'app (altre società,
risposte DSAR) non passano dalla casella di Races. Si usa con `Mail::mailer('msgraph')`.

## Prerequisiti (amministratore del tenant)

1. Entra ID, Registrazioni app: nuova app «UnicoGDPR Mailer», solo questo tenant.
2. Autorizzazioni API, Microsoft Graph, autorizzazioni applicazione: `Mail.Send`, con consenso amministratore.
3. Certificati e segreti: nuovo segreto client; annotarne la scadenza.
4. Limitare l'app alla sola casella privacy@races.it, altrimenti `Mail.Send` vale su tutte le caselle:
   RBAC per applicazioni in Exchange Online (consigliato), oppure
   `New-ApplicationAccessPolicy -AppId <client_id> -PolicyScopeGroupId <gruppo-con-solo-privacy@races.it> -AccessRight RestrictAccess`
   e verifica con `Test-ApplicationAccessPolicy -Identity privacy@races.it -AppId <client_id>`.

## Comportamento

- Il mittente è sempre `MS_GRAPH_MAILBOX`; l'email viene salvata in Posta inviata.
- Token con cache fino a 2 minuti prima della scadenza; su 401 viene rinnovato una volta.
- 429: attende `Retry-After`; 5xx: fino a 3 tentativi con attesa crescente; 403 (policy o permessi): errore immediato.
- Allegati in linea fino a 3 MB ciascuno; oltre, l'invio è rifiutato con un errore chiaro.
- Ogni invio, riuscito o no, è registrato nella tabella `mail_send_logs` (destinatari, oggetto, numero allegati,
  esito, errore) per l'audit GDPR. Token e segreti non vengono mai scritti nel registro.

## Prova

`php artisan mail:test-graph indirizzo@esempio.it` (solo ambiente locale o di staging) invia un'email di prova:
va controllata in Posta inviata della casella. Da un'altra casella del tenant l'invio deve fallire con 403.

## Scadenza e rotazione del segreto

1. Prima della scadenza, in Entra ID creare un secondo segreto client.
2. Aggiornare `MS_GRAPH_CLIENT_SECRET` nel `.env` e svuotare la cache (`php artisan cache:clear`).
3. Eseguire `mail:test-graph` e controllare Posta inviata.
4. Eliminare il vecchio segreto.

## Messa in produzione

Eseguire `php artisan migrate` (crea `mail_send_logs`) dopo il pull.
