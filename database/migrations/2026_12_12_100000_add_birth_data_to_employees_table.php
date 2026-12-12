<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('employees', 'birth_date')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->date('birth_date')->nullable()->after('tax_code')->comment('Data di nascita (ricavata dal codice fiscale)');
                $table->string('birth_place')->nullable()->after('birth_date')->comment('Luogo di nascita (ricavato dal codice fiscale)');
            });
        }
    }

    public function down(): void
    {
        Schema::table('employees', fn (Blueprint $table) => $table->dropColumn(['birth_date', 'birth_place']));
    }
};
