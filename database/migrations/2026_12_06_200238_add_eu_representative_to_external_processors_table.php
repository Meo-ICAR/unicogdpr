<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('external_processors', function (Blueprint $table): void {
            $table->text('eu_representative')->nullable()->after('legal_representative');
        });
    }

    public function down(): void
    {
        Schema::table('external_processors', function (Blueprint $table): void {
            $table->dropColumn('eu_representative');
        });
    }
};
