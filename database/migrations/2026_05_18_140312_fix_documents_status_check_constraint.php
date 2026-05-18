<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // 1. Supprimer l'ancienne contrainte CHECK (si elle existe)
        DB::statement('ALTER TABLE documents DROP CONSTRAINT IF EXISTS documents_statut_document_check');
        
        // 2. Créer la nouvelle contrainte avec TOUTES les valeurs possibles
        DB::statement("ALTER TABLE documents ADD CONSTRAINT documents_statut_document_check CHECK (statut_document IN ('brouillon', 'soumis', 'valide', 'rejete', 'rejeté'))");
        
        // 3. Mettre à jour les données existantes (unifier avec ou sans accent)
        DB::statement("UPDATE documents SET statut_document = 'rejete' WHERE statut_document = 'rejeté'");
        DB::statement("UPDATE documents SET statut_validation = 'rejete' WHERE statut_validation = 'rejeté'");
    }

    public function down()
    {
        DB::statement('ALTER TABLE documents DROP CONSTRAINT IF EXISTS documents_statut_document_check');
        DB::statement("ALTER TABLE documents ADD CONSTRAINT documents_statut_document_check CHECK (statut_document IN ('brouillon', 'soumis', 'valide', 'rejete'))");
    }
};