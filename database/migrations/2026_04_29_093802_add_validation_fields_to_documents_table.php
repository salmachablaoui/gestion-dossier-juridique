<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            // Vérifier si les colonnes existent avant de les ajouter
            if (!Schema::hasColumn('documents', 'statut_validation')) {
                $table->enum('statut_validation', ['en_attente', 'valide', 'rejete'])->default('en_attente')->after('statut');
            }
            if (!Schema::hasColumn('documents', 'commentaire_validation')) {
                $table->text('commentaire_validation')->nullable()->after('statut_validation');
            }
            if (!Schema::hasColumn('documents', 'valide_par')) {
                $table->foreignId('valide_par')->nullable()->constrained('users')->after('commentaire_validation');
            }
            if (!Schema::hasColumn('documents', 'date_validation')) {
                $table->datetime('date_validation')->nullable()->after('valide_par');
            }
            if (!Schema::hasColumn('documents', 'statut_document')) {
                $table->enum('statut_document', ['brouillon', 'soumis', 'valide'])->default('brouillon')->after('date_validation');
            }
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropColumn([
                'statut_validation',
                'commentaire_validation',
                'valide_par',
                'date_validation',
                'statut_document'
            ]);
        });
    }
};