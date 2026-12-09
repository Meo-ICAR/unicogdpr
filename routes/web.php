<?php

use App\Http\Controllers\Admin\CompanyLogoController;
use App\Http\Controllers\Admin\DocumentSignedDownloadController;
use App\Http\Controllers\BpmBridgeController;
use App\Http\Controllers\CompanyPortal\DocumentDownloadController;
use App\Http\Controllers\CompanyPortal\DpiaReportController;
use App\Http\Controllers\GoogleDriveController;
use App\Http\Controllers\GoogleMailOAuthController;
use App\Http\Controllers\IncomingEmailAttachmentController;
use App\Http\Controllers\MicrosoftMailOAuthController;
use App\Http\Controllers\VendorAuditQuestionnaireController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');

// Collegamento di una casella Microsoft 365 con OAuth 2.0. L'indirizzo di ritorno va registrato nell'app su Azure.
// Il ritorno è fuori dal gruppo `auth` perché serve anche al consenso dell'amministratore del tenant (che non ha accesso qui).
Route::get('/mail-oauth/microsoft/callback', [MicrosoftMailOAuthController::class, 'callback'])->name('mail-oauth.microsoft.callback');
Route::get('/mail-oauth/microsoft/{account}', [MicrosoftMailOAuthController::class, 'redirect'])->middleware('auth')->whereNumber('account')->name('mail-oauth.microsoft.redirect');

// Collegamento di una casella Gmail / Google Workspace con OAuth 2.0 (scope IMAP). L'indirizzo di ritorno va registrato nel client OAuth su Google Cloud.
Route::get('/mail-oauth/google/callback', [GoogleMailOAuthController::class, 'callback'])->name('mail-oauth.google.callback');
Route::get('/mail-oauth/google/{account}', [GoogleMailOAuthController::class, 'redirect'])->middleware('auth')->whereNumber('account')->name('mail-oauth.google.redirect');

Route::get('/drive/files', [GoogleDriveController::class, 'listFiles']);
// La rotta riceve l'ID del soggetto (es: l'agente) e il token di sicurezza nei parametri.
// Throttling per limitare il brute force sul token.
Route::get('/bpm-landing/{subjectId}', [BpmBridgeController::class, 'handle'])
    ->middleware('throttle:10,1')
    ->name('bpm.landing');

Route::get('/admin/manuale', function () {
    return response()->download(public_path('docs/Manuale Proforma.pdf'), 'Manuale Proforma.pdf');
})->name('filament.admin.pages.manuale');

Route::get('/admin/manuale-tecnico', function () {
    return response(file_get_contents(resource_path('manuals/manuale-tecnico.html')))
        ->header('Content-Type', 'text/html; charset=utf-8');
})->name('filament.admin.pages.manuale-tecnico');

Route::get('/admin/manuale-utente', function () {
    return response(file_get_contents(resource_path('docs/manuale-utente.html')))
        ->header('Content-Type', 'text/html; charset=utf-8');
})->name('filament.admin.pages.manuale-utente');

Route::get('/admin/prompt-vibe-coding', function () {
    return response(file_get_contents(resource_path('docs/prompt-vibe-coding.html')))
        ->header('Content-Type', 'text/html; charset=utf-8');
})->name('filament.admin.pages.prompt-vibe-coding');

// Portale pubblico (non autenticato) per la compilazione dei questionari
// fornitori Art. 28 GDPR: l'accesso è protetto dal token univoco nell'URL.
Route::get('/fornitori/questionario/{token}', [VendorAuditQuestionnaireController::class, 'show'])
    ->name('vendor-audit.show');
Route::post('/fornitori/questionario/{token}', [VendorAuditQuestionnaireController::class, 'submit'])
    ->name('vendor-audit.submit');

// Portale di sola consultazione per gli admin/titolari delle company: download
// del report PDF di una DPIA, protetto dal guard 'web' + verifica di appartenenza.
Route::get('/portale-dpia/{dpia}/report', DpiaReportController::class)
    ->middleware('auth')
    ->name('company-portal.dpia.report');

// Portale di sola consultazione: download di un documento aziendale (disco
// privato 'documenti'), protetto dal guard 'web' + verifica di appartenenza.
Route::get('/portale-documenti/{document}/download', DocumentDownloadController::class)
    ->middleware('auth')
    ->name('company-portal.document.download');

// Download multiplo (non-ZIP) di documenti dal pannello DPO: ogni file viene
// aperto dal browser con una propria URL firmata a breve scadenza, generata
// solo dopo l'esecuzione di una bulk action autorizzata (vedi
// HasNominaIncaricatoBulkActions::downloadNominaBulkAction()).
Route::get('/admin-documenti/{document}/scarica', DocumentSignedDownloadController::class)
    ->middleware('signed')
    ->name('admin.document.signed-download');

// Allegati delle email in arrivo (disco privato): visualizzazione inline o
// download, solo per utenti autenticati (vedi IncomingEmailInfolist).
Route::get('/posta-allegati/{media}', IncomingEmailAttachmentController::class)
    ->middleware('auth')
    ->name('incoming-email.attachment');

// Logo aziendale mostrato nello switcher tenant di Filament (vedi
// Company::getFilamentAvatarUrl()): servito inline dietro autenticazione di
// sessione, come gli altri download di Document.
Route::get('/companies/{company}/logo', CompanyLogoController::class)
    ->middleware('auth')
    ->name('company.logo');
