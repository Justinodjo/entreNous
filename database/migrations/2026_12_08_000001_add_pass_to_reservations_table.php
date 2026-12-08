<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->string('pass_code', 40)->nullable()->unique()->after('access_token');   // code secret du QR code
            $table->timestamp('checked_in_at')->nullable()->after('pass_code');             // heure de validation à l'accueil
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropUnique(['pass_code']);
            $table->dropColumn(['pass_code', 'checked_in_at']);
        });
    }
};