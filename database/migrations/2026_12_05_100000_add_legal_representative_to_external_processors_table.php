<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('external_processors', function (Blueprint $table) {
            $table->string('legal_representative')->nullable()->after('dpo_contact');
        });

        // Precompila dalle note storiche ("Amministratore: NOME.").
        foreach (\Illuminate\Support\Facades\DB::table('external_processors')->whereNotNull('notes')->get(['id', 'notes']) as $row) {
            if (preg_match('/^Amministratore:\s*([^.\n]+?)\.?\s*$/mi', $row->notes, $m)) {
                \Illuminate\Support\Facades\DB::table('external_processors')->where('id', $row->id)->update(['legal_representative' => trim($m[1])]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('external_processors', function (Blueprint $table) {
            $table->dropColumn('legal_representative');
        });
    }
};
