<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tipi documento del plico privacy dei fornitori (task Fornitori-Privacy della suite): nome => [monitorato, durata in anni].
     */
    private const TYPES = [
        'Questionario di due diligence privacy fornitore' => [true, 1],
        'Certificazione di sicurezza fornitore (ISO 27001 / SOC 2)' => [true, 1],
        'Elenco sub-responsabili e autorizzazione' => [false, null],
        'Trasferimenti extra SEE (SCC / DPF e TIA)' => [false, null],
        'Polizza cyber del fornitore' => [true, 1],
        'Continuità operativa e uscita dal servizio' => [false, null],
        'Referente privacy e contatto data breach del fornitore' => [false, null],
    ];

    public function up(): void
    {
        if (! Schema::hasTable('document_types')) {
            return;
        }

        foreach (self::TYPES as $name => [$monitored, $years]) {
            if (DB::table('document_types')->where('name', $name)->exists()) {
                continue;
            }

            DB::table('document_types')->insert([
                'name' => $name,
                'slug' => str($name)->slug()->toString(),
                'is_monitored' => $monitored,
                'duration' => $years,
                'duration_unit' => $years ? 'years' : 'days',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('document_types')->whereIn('name', array_keys(self::TYPES))->delete();
    }
};
