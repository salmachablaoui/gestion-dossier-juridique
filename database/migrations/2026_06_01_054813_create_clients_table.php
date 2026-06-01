<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('reference_client')->unique();
            $table->foreignId('port_id')->constrained()->onDelete('restrict');
            $table->enum('categorie_client', ['Administratif', 'Operationnel', 'Ordinaire'])->default('Ordinaire');
            $table->string('activite_client')->nullable();
            $table->enum('type_client', ['Personne physique', 'Personne morale']);
            $table->string('nom_client');
            $table->string('telephone')->nullable();
            $table->string('telephone_secondaire')->nullable();
            $table->string('email')->nullable();
            $table->text('adresse')->nullable();
            $table->string('ville')->nullable();
            $table->string('pays')->default('Maroc');
            $table->string('nom_responsable')->nullable();
            $table->string('telephone_responsable')->nullable();
            $table->string('email_responsable')->nullable();
            $table->enum('statut', ['Actif', 'Inactif', 'Suspendu'])->default('Actif');
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();
            $table->softDeletes();
            
            // Index pour la recherche
            $table->index('reference_client');
            $table->index('nom_client');
            $table->index('statut');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};