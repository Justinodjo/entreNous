<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 20)->nullable()->unique();
            $table->foreignId('dinner_id')->constrained('dinners')->restrictOnDelete();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->string('job_title', 150);
            $table->string('company', 150);
            $table->string('phone', 30);
            $table->string('email');
            $table->text('challenge');
            $table->string('dietary_notes')->nullable();
            $table->enum('payment_method', ['mtn_momo', 'moov_money', 'card']);
            $table->enum('payment_status', ['pending', 'paid', 'refunded'])->default('pending');
            $table->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $table->unsignedInteger('price_fcfa');
            $table->unsignedInteger('service_fee_fcfa')->default(0);
            $table->unsignedInteger('total_fcfa');
            $table->string('access_token', 64)->unique();
            $table->timestamp('confidentiality_accepted_at');
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();

            $table->index(['dinner_id', 'status']);
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
