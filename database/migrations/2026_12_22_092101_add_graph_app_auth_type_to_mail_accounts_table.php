<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Estende l'enum mail_accounts.auth_type con 'graph_app': lettura con Microsoft Graph e permesso
 * applicativo Mail.Read limitato alla casella, senza password né token dell'utente.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mail_accounts', function (Blueprint $table) {
            $table->enum('auth_type', ['password', 'oauth2', 'graph_app'])
                ->default('password')
                ->comment('Metodo di autenticazione')
                ->change();
        });
    }

    public function down(): void
    {
        Schema::table('mail_accounts', function (Blueprint $table) {
            $table->enum('auth_type', ['password', 'oauth2'])
                ->default('password')
                ->comment('Metodo di autenticazione')
                ->change();
        });
    }
};
