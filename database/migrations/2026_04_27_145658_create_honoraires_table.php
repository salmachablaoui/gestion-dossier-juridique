<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('honoraires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dossier_id')->constrained('dossiers')->onDelete('cascade');
            $table->foreignId('avocat_id')->nullable()->constrained('avocats')->nullOnDelete();
            $table->decimal('montant_total', 15, 2);
            $table->decimal('montant_paye', 15, 2)->default(0);
            $table->integer('nombre_tranches')->default(1);
            $table->enum('type_paiement', ['unique', 'tranches'])->default('unique');
            $table->enum('statut', ['impaye', 'partiel', 'paye'])->default('impaye');
            $table->date('date_limite')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('honoraires');
    }
};