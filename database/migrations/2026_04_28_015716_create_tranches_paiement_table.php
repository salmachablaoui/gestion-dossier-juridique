<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tranches_paiement', function (Blueprint $table) {
            $table->id();
            $table->foreignId('honoraire_id')->constrained('honoraires')->onDelete('cascade');
            $table->integer('numero_tranche');
            $table->decimal('montant', 15, 2);
            $table->date('date_echeance');
            $table->decimal('montant_paye', 15, 2)->default(0);
            $table->enum('statut', ['impaye', 'partiel', 'paye'])->default('impaye');
            $table->date('date_paiement')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tranches_paiement');
    }
};