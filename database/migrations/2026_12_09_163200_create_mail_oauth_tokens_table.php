<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Token OAuth delegati con cui l'app invia con Microsoft Graph come una casella (es. privacy@races.it).
     */
    public function up(): void
    {
        Schema::create('mail_oauth_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('mailbox')->unique();
            $table->string('user_principal_name')->nullable();
            $table->text('refresh_token');
            $table->text('access_token')->nullable();
            $table->timestamp('access_token_expires_at')->nullable();
            $table->text('scope')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mail_oauth_tokens');
    }
};
