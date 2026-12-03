<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->boolean('contact_consent')->default(false)->after('confidentiality_accepted_at');
            $table->timestamp('reminder_sent_at')->nullable()->after('contact_consent');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['contact_consent', 'reminder_sent_at']);
        });
    }
};