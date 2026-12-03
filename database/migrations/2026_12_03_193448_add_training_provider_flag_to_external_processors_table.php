<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** @var list<string> Tipi documento del plico dei fornitori di formazione e-learning (Circolare OAM 71/26). */
    private const TYPES = [
        'Certificazione di qualità ente di formazione',
        'Attestazione conformità piattaforma e-learning OAM',
    ];

    public function up(): void
    {
        if (! Schema::hasColumn('external_processors', 'is_training_provider')) {
            Schema::table('external_processors', function (Blueprint $table): void {
                $table->boolean('is_training_provider')->default(false)->after('is_critical_service');
            });
        }

        foreach (self::TYPES as $name) {
            if (! DB::table('document_types')->where('name', $name)->exists()) {
                DB::table('document_types')->insert([
                    'name' => $name,
                    'slug' => str($name)->slug()->toString(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('external_processors', function (Blueprint $table): void {
            $table->dropColumn('is_training_provider');
        });

        DB::table('document_types')->whereIn('name', self::TYPES)->delete();
    }
};
