<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Les numéros de transaction sont propres à chaque environnement : « 1234 » en sandbox n'est pas « 1234 » en live.
            $table->string('environment', 10)->default('sandbox')->after('provider');   // les paiements existants sont des essais sandbox
            $table->dropUnique(['provider_transaction_id']);
            $table->unique(['environment', 'provider_transaction_id']);
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique(['environment', 'provider_transaction_id']);
            $table->unique('provider_transaction_id');
            $table->dropColumn('environment');
        });
    }
};