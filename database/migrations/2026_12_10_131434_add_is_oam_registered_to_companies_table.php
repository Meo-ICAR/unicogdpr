<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('companies', 'is_oam_registered')) {
            return;
        }

        Schema::table('companies', function (Blueprint $table) {
            $table->boolean('is_oam_registered')->default(true)->comment('Iscritta all\'Elenco OAM: nei documenti privacy compaiono i riferimenti all\'OAM e alla mediazione creditizia');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('companies', 'is_oam_registered')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropColumn('is_oam_registered');
            });
        }
    }
};
