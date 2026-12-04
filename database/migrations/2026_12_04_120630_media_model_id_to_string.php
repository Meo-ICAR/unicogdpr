<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Company e Document hanno chiave UUID: con model_id numerico Spatie non può
 * allegare media (es. firma e timbro del titolare, logo aziendale).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE media MODIFY model_id VARCHAR(36) NOT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE media MODIFY model_id BIGINT UNSIGNED NOT NULL');
    }
};
