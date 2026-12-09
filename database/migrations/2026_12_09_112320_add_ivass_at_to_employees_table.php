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
        if (Schema::hasColumn('employees', 'ivass_at')) {
            return;
        }

        Schema::table('employees', function (Blueprint $table) {
            $table->date('ivass_at')->nullable()->after('ivass_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('employees', 'ivass_at')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropColumn('ivass_at');
            });
        }
    }
};
