<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tranches_paiement', function (Blueprint $table) {
            $table->string('mode_paiement')->nullable()->after('date_paiement');
            $table->string('reference')->nullable()->after('mode_paiement');
            $table->text('commentaire')->nullable()->after('reference');
        });
    }

    public function down(): void
    {
        Schema::table('tranches_paiement', function (Blueprint $table) {
            $table->dropColumn(['mode_paiement', 'reference', 'commentaire']);
        });
    }
};