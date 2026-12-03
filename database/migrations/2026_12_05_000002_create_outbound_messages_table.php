<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('outbound_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->nullable()->constrained()->nullOnDelete();
            $table->string('channel', 20);            // whatsapp | sms
            $table->string('kind', 40);               // payment_confirmed | reminder | cancelled
            $table->string('status', 20);             // sent | failed
            $table->text('error')->nullable();
            $table->timestamps();

            $table->index(['reservation_id', 'kind']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('outbound_messages');
    }
};