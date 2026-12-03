<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * L'import dei ruoli dalla suite (RoleImporter) copia anche la colonna `resource`
 * dei permessi, che nel database di unicogdpr mancava.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('employee_type_permissions', 'resource')) {
            return;
        }

        Schema::table('employee_type_permissions', function (Blueprint $table): void {
            $table->string('resource')->nullable()->after('resource_id');
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('employee_type_permissions', 'resource')) {
            Schema::table('employee_type_permissions', function (Blueprint $table): void {
                $table->dropColumn('resource');
            });
        }
    }
};
