<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seances', function (Blueprint $table) {
            // Ajouter les colonnes manquantes si elles n'existent pas
            if (!Schema::hasColumn('seances', 'statut')) {
                $table->enum('statut', ['programmee', 'realisee', 'reportee'])->default('programmee');
            }
            if (!Schema::hasColumn('seances', 'heure')) {
                $table->string('heure')->nullable();
            }
            if (!Schema::hasColumn('seances', 'lieu')) {
                $table->string('lieu')->nullable();
            }
            if (!Schema::hasColumn('seances', 'decision')) {
                $table->text('decision')->nullable();
            }
            if (!Schema::hasColumn('seances', 'notes')) {
                $table->text('notes')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('seances', function (Blueprint $table) {
            $table->dropColumn(['statut', 'heure', 'lieu', 'decision', 'notes']);
        });
    }
};