<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dinners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sector_id')->constrained('sectors')->restrictOnDelete();
            $table->foreignId('partner_id')->nullable()->constrained('partners')->restrictOnDelete();
            $table->string('title', 150);
            $table->string('title_accent', 60)->default('à table');
            $table->string('slug', 160)->unique();
            $table->string('headline', 255)->nullable();
            $table->text('intro')->nullable();
            $table->string('chef_name', 120)->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->unsignedSmallInteger('capacity')->default(12);
            $table->unsignedInteger('price_fcfa')->default(0);
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->json('audience')->nullable();
            $table->json('program')->nullable();
            $table->text('recap')->nullable();
            $table->unsignedSmallInteger('attendees_count')->nullable();
            $table->string('cover_image')->nullable();
            $table->timestamps();

            $table->index(['status', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dinners');
    }
};
