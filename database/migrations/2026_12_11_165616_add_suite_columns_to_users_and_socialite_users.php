<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Allinea users e socialite_users allo schema del database unicosuite.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'whatsapp_number')) {
                $table->string('whatsapp_number', 30)->nullable();
            }
            if (! Schema::hasColumn('users', 'cf')) {
                $table->char('cf', 16)->nullable();
            }
            if (! Schema::hasColumn('users', 'microsoft_token')) {
                $table->string('microsoft_token', 100)->nullable();
            }
            if (! Schema::hasColumn('users', 'microsoft_refresh_token')) {
                $table->string('microsoft_refresh_token', 100)->nullable();
            }
            if (! Schema::hasColumn('users', 'azure_id')) {
                $table->string('azure_id', 191)->nullable();
            }
            if (! Schema::hasColumn('users', 'microsoft_id')) {
                $table->string('microsoft_id', 191)->nullable();
            }
            if (! Schema::hasColumn('users', 'company_id')) {
                $table->unsignedBigInteger('company_id')->nullable();
            }
            if (! Schema::hasColumn('users', 'deleted_at')) {
                $table->timestamp('deleted_at')->nullable();
            }
        });

        Schema::table('socialite_users', function (Blueprint $table) {
            if (! Schema::hasColumn('socialite_users', 'token')) {
                $table->text('token')->nullable();
            }
            if (! Schema::hasColumn('socialite_users', 'refresh_token')) {
                $table->text('refresh_token')->nullable();
            }
            if (! Schema::hasColumn('socialite_users', 'email')) {
                $table->string('email')->nullable();
            }
            if (! Schema::hasColumn('socialite_users', 'avatar')) {
                $table->string('avatar')->nullable();
            }
            if (! Schema::hasColumn('socialite_users', 'expires_at')) {
                $table->timestamp('expires_at')->nullable();
            }
            if (! Schema::hasColumn('socialite_users', 'is_personal')) {
                $table->boolean('is_personal')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['whatsapp_number', 'cf', 'microsoft_token', 'microsoft_refresh_token', 'azure_id', 'microsoft_id', 'company_id', 'deleted_at']);
        });

        Schema::table('socialite_users', function (Blueprint $table) {
            $table->dropColumn(['token', 'refresh_token', 'email', 'avatar', 'expires_at', 'is_personal']);
        });
    }
};
