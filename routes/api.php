<?php

use App\Http\Controllers\Api\ModelFieldsApiController;
use App\Http\Controllers\Api\ModelFieldValueApiController;
use App\Http\Controllers\Api\NomineApiController;
use App\Http\Controllers\Api\UserLookupApiController;
use App\Http\Middleware\VerifyNomineApiKey;
use Illuminate\Support\Facades\Route;

// Consumato da UnicoBPM per configurare i processi (select dei campi
// disponibili) e per scrivere un campo senza accedere direttamente ai
// modelli di UnicoGDPR. Nessuna autenticazione per ora (ambiente non di
// produzione), da aggiungere prima del rilascio.
Route::get('/models/{model}/fields', [ModelFieldsApiController::class, 'show'])->name('api.models.fields');
Route::get('/models/{model}/{id}', [ModelFieldValueApiController::class, 'show'])->name('api.models.show-record');
Route::patch('/models/{model}/{id}', [ModelFieldValueApiController::class, 'update'])->name('api.models.update-field');

// Consumato da UnicoBPM per verificare se l'utente loggato ha un account anche qui.
Route::get('/users/lookup', [UserLookupApiController::class, 'show'])->name('api.users.lookup');

// Consumato da unicooam per inviare le nomine privacy e seguirne la firma nello scadenziario. Dati personali: chiave dedicata
// X-Api-Key (NOMINE_API_KEY), senza chiave risponde 503.
Route::middleware([VerifyNomineApiKey::class, 'throttle:60,1'])->prefix('nomine')->group(function (): void {
    Route::get('/', [NomineApiController::class, 'index'])->name('api.nomine.index');
    Route::get('/{document}/pdf', [NomineApiController::class, 'pdf'])->name('api.nomine.pdf');
    Route::post('/{document}/firmata', [NomineApiController::class, 'firmata'])->name('api.nomine.firmata');
});
