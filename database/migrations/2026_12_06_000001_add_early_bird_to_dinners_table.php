<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dinners', function (Blueprint $table) {
            $table->unsignedInteger('early_bird_price_fcfa')->nullable()->after('price_fcfa');
            $table->date('early_bird_until')->nullable()->after('early_bird_price_fcfa');
        });
    }

    public function down(): void
    {
        Schema::table('dinners', function (Blueprint $table) {
            $table->dropColumn(['early_bird_price_fcfa', 'early_bird_until']);
        });
    }
};