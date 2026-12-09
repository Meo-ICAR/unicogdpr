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
        Schema::create('mail_send_logs', function (Blueprint $table) {
            $table->id();
            $table->string('mailer', 40)->index();
            $table->string('from_address')->nullable();
            $table->text('recipients');
            $table->string('subject', 500)->nullable();
            $table->unsignedSmallInteger('attachments_count')->default(0);
            $table->string('status', 20)->index()->comment('sent | failed');
            $table->text('error')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mail_send_logs');
    }
};
