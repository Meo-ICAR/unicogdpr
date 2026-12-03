<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tipi documento locali del plico privacy: istruzioni documentate al responsabile (allegato della nomina).
     */
    private const INSTRUCTIONS_TYPE = 'Istruzioni documentate al responsabile';

    public function up(): void
    {
        Schema::table('external_processors', function (Blueprint $table): void {
            if (! Schema::hasColumn('external_processors', 'transfers_outside_eea')) {
                $table->boolean('transfers_outside_eea')->default(false)->after('sub_processors_list_url');
            }

            if (! Schema::hasColumn('external_processors', 'is_critical_service')) {
                $table->boolean('is_critical_service')->default(false)->after('transfers_outside_eea');
            }
        });

        if (! DB::table('document_types')->where('name', self::INSTRUCTIONS_TYPE)->exists()) {
            DB::table('document_types')->insert([
                'name' => self::INSTRUCTIONS_TYPE,
                'slug' => str(self::INSTRUCTIONS_TYPE)->slug()->toString(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('external_processors', function (Blueprint $table): void {
            $table->dropColumn(['transfers_outside_eea', 'is_critical_service']);
        });

        DB::table('document_types')->where('name', self::INSTRUCTIONS_TYPE)->delete();
    }
};
