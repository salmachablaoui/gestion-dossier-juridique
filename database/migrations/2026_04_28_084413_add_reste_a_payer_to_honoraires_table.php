<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('honoraires', function (Blueprint $table) {
            if (!Schema::hasColumn('honoraires', 'reste_a_payer')) {
                $table->decimal('reste_a_payer', 15, 2)->default(0)->after('montant_paye');
            }
            // Supprimer la colonne versements si elle existe
            if (Schema::hasColumn('honoraires', 'versements')) {
                $table->dropColumn('versements');
            }
        });
    }

    public function down(): void
    {
        Schema::table('honoraires', function (Blueprint $table) {
            $table->dropColumn('reste_a_payer');
        });
    }
};