<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seances', function (Blueprint $table) {
            $table->time('heure')->nullable()->after('date_seance');
            $table->string('lieu')->nullable()->after('heure');
            // Renommer date_seance en date_seance (déjà existant)
            // Statut déjà existant, garder 'programmee', 'realisee', 'reportee'
            // decision déjà existant
            // notes déjà existant
        });
    }

    public function down(): void
    {
        Schema::table('seances', function (Blueprint $table) {
            $table->dropColumn(['heure', 'lieu']);
        });
    }
};