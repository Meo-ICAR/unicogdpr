<?php

namespace App\Support;

/**
 * Profili di trattamento per ruolo dell'organigramma (chiavi di
 * Employee::employee_roles, in minuscolo): descrivono ambito dei dati e
 * istruzioni specifiche da riportare nelle nomine personalizzate.
 */
class NominaRoleProfiles
{
    /**
     * @var array<string, array{titolo: string, ambito: string, istruzioni: string}>
     */
    private const PROFILES = [
        'istruttore' => [
            'titolo' => 'Istruttore pratiche',
            'ambito' => 'dati anagrafici, reddituali, documenti di identità e dati finanziari dei richiedenti finanziamento contenuti nelle pratiche istruite.',
            'istruzioni' => 'Trattare la documentazione delle pratiche solo nel gestionale; non conservare copie locali né inviare documenti a caselle non aziendali; verificare che il consenso e l\'informativa risultino acquisiti prima dell\'invio all\'istituto.',
        ],
        'commerciale' => [
            'titolo' => 'Area commerciale',
            'ambito' => 'dati di contatto e di profilazione di lead, prospect e clienti, e liste commerciali.',
            'istruzioni' => 'Contattare solo nominativi con base giuridica valida, verificando consensi e opposizioni; non cedere né duplicare le liste.',
        ],
        'supervisione commerciale' => [
            'titolo' => 'Supervisione commerciale',
            'ambito' => 'dati di contatto e di profilazione di lead, prospect e clienti trattati dai commerciali e dai collaboratori coordinati, e relativi esiti di contatto.',
            'istruzioni' => 'Verificare che i commerciali coordinati contattino solo nominativi con base giuridica valida, rispettino consensi e opposizioni e non conservino liste fuori dal gestionale; segnalare tempestivamente al referente privacy ogni anomalia o violazione.',
        ],
        'marketing e referente outsourcing' => [
            'titolo' => 'Marketing e referente outsourcing',
            'ambito' => 'dati di contatto e di campagna di lead e clienti, e dati personali trattati dai fornitori in outsourcing con cui coordina l\'attività.',
            'istruzioni' => 'Segnalare al referente privacy ogni nuovo fornitore che tratti dati prima dell\'attivazione, così da formalizzarne la nomina a responsabile.',
        ],
        'coordinatore back office' => [
            'titolo' => 'Coordinatore back office',
            'ambito' => 'pratiche e fascicoli dei clienti in ogni fase, con accesso supervisore agli operatori di back office.',
            'istruzioni' => 'Assegnare i profili di accesso secondo il minimo privilegio e segnalare tempestivamente ingressi e cessazioni di operatori per aggiornare i permessi.',
        ],
        'back office quinto e tfs' => [
            'titolo' => 'Back office cessione del quinto e TFS',
            'ambito' => 'dati anagrafici, dati sul rapporto di lavoro e sul trattamento economico, certificazioni di stipendio e documentazione TFS dei richiedenti.',
            'istruzioni' => 'Trattare i dati previdenziali e di impiego solo per la pratica in corso e scambiarli con enti e datori di lavoro unicamente su canali tracciati (PEC o portali).',
        ],
        'segreteria amministrativa' => [
            'titolo' => 'Segreteria amministrativa',
            'ambito' => 'dati anagrafici e amministrativi di collaboratori, clienti e fornitori, posta, protocollo e archivio.',
            'istruzioni' => 'Custodire la documentazione cartacea in archivi chiusi e non inoltrare documenti a destinatari non verificati.',
        ],
        'segreteria di rete' => [
            'titolo' => 'Segreteria di rete',
            'ambito' => 'dati anagrafici, di iscrizione OAM e di formazione dei collaboratori della rete distributiva.',
            'istruzioni' => 'Limitare le comunicazioni sui collaboratori ai soli destinatari autorizzati.',
        ],
        'contabile' => [
            'titolo' => 'Contabilità',
            'ambito' => 'dati contabili, fiscali e di fatturazione di clienti, fornitori e collaboratori.',
            'istruzioni' => 'Non esportare dati contabili fuori dagli strumenti aziendali; condividere documenti con il commercialista solo tramite canali protetti.',
        ],
        'contabile responsabile' => [
            'titolo' => 'Responsabile contabilità',
            'ambito' => 'dati contabili, fiscali e di bilancio della società, inclusi dati di collaboratori e fornitori.',
            'istruzioni' => 'Disciplinare gli accessi dei contabili al gestionale secondo il minimo privilegio.',
        ],
        'affari societari e contabilità' => [
            'titolo' => 'Affari societari e contabilità',
            'ambito' => 'dati di soci, amministratori e organi sociali, libri e adempimenti societari.',
            'istruzioni' => 'Trattare i dati degli organi sociali solo per gli adempimenti di legge.',
        ],
        'legale' => [
            'titolo' => 'Funzione legale',
            'ambito' => 'dati personali contenuti in reclami, contenziosi, pareri e contratti, anche relativi a condanne o reati ove strettamente necessari.',
            'istruzioni' => 'Applicare il segreto professionale; conservare i fascicoli solo nei repository riservati.',
        ],
        'compliance' => [
            'titolo' => 'Funzione compliance',
            'ambito' => 'documentazione operativa, pratiche, reclami e dati della rete necessari alle verifiche di secondo livello.',
            'istruzioni' => 'Usare i dati solo per le verifiche pianificate e riportare gli esiti in forma aggregata ove possibile.',
        ],
        'antiriciclaggio' => [
            'titolo' => 'Antiriciclaggio',
            'ambito' => 'dati di adeguata verifica, titolari effettivi, operazioni e segnalazioni sospette.',
            'istruzioni' => 'Rispettare il divieto di comunicare al cliente l\'esistenza di una segnalazione; accedere ai dati AML solo per la funzione.',
        ],
        'sos' => [
            'titolo' => 'Segnalazione operazioni sospette (SOS)',
            'ambito' => 'dati di operazioni sospette e relativi fascicoli, trattati in via riservata.',
            'istruzioni' => 'Mantenere la riservatezza assoluta sulle segnalazioni e conservare gli atti separatamente dalle pratiche ordinarie.',
        ],
        'responsabile whistleblowing' => [
            'titolo' => 'Gestione segnalazioni whistleblowing',
            'ambito' => 'dati identificativi dei segnalanti e dei segnalati e contenuto delle segnalazioni.',
            'istruzioni' => 'Tutelare l\'identità del segnalante (D.Lgs. 24/2023) e non rivelarla a soggetti non autorizzati.',
        ],
        'organizzazione e risorse umane' => [
            'titolo' => 'Organizzazione e risorse umane',
            'ambito' => 'dati di dipendenti e collaboratori, candidature e curricula, e dati particolari ove necessari (art. 9 GDPR).',
            'istruzioni' => 'Trattare i dati particolari dei lavoratori solo per obblighi di legge e limitare gli accessi alle sole persone autorizzate.',
        ],
        'audit' => [
            'titolo' => 'Funzione di controllo interno (internal audit)',
            'ambito' => 'documentazione operativa, pratiche a campione, sistemi gestionali e dati della rete per le verifiche di terzo livello.',
            'istruzioni' => 'Prelevare dati solo a campione e per le verifiche pianificate; non trattenere copie oltre la relazione.',
        ],
        'it' => [
            'titolo' => 'Assistenza informatica',
            'ambito' => 'sistemi, server, tenant Microsoft 365, backup e postazioni, con accesso potenziale a tutti i dati ivi contenuti.',
            'istruzioni' => 'Accedere ai contenuti solo se indispensabile all\'intervento; registrare gli interventi privilegiati.',
        ],
        'cda' => [
            'titolo' => 'Consiglio di amministrazione',
            'ambito' => 'dati contenuti in relazioni, report, bilanci e verbali sottoposti all\'organo amministrativo.',
            'istruzioni' => 'Custodire riservatamente il materiale delle riunioni e restituirlo o distruggerlo secondo le istruzioni.',
        ],
        'amministratore delegato' => [
            'titolo' => 'Amministratore delegato',
            'ambito' => 'tutti i trattamenti della società, per le esigenze di direzione e controllo.',
            'istruzioni' => 'Esercitare i poteri di accesso nel rispetto del principio di necessità; sovrintendere all\'adozione delle misure di sicurezza.',
        ],
    ];

    /**
     * @param  list<string>|null  $roles
     * @return list<array{titolo: string, ambito: string, istruzioni: string}>
     */
    public static function for(?array $roles): array
    {
        $profiles = [];

        foreach ($roles ?? [] as $role) {
            $key = mb_strtolower(trim((string) $role));

            if (isset(self::PROFILES[$key])) {
                $profiles[] = self::PROFILES[$key];
            }
        }

        return $profiles;
    }
}
