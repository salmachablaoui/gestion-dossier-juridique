<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dossier_id')->constrained('dossiers')->onDelete('cascade');
            $table->string('nom_fichier');
            $table->string('chemin_fichier');
            $table->enum('type_document', [
                'lettre_designation',
                'mise_en_demeure',
                'requete',
                'jugement',
                'detention_pv',
                'devis',
                'facture',
                'acte_service'
            ]);
            $table->enum('statut', ['en_attente', 'scanne', 'valide'])->default('en_attente');
            $table->text('description')->nullable();
            $table->foreignId('scanne_par')->nullable()->constrained('users');
            $table->datetime('date_scan')->nullable();
            $table->integer('nombre_pages')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};