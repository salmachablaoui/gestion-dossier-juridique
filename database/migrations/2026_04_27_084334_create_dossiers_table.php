<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dossiers', function (Blueprint $table) {
            $table->id();
            $table->string('numero_dossier')->unique();
            $table->string('affaire');
            $table->text('objet_litige');
            $table->decimal('enjeu_financier', 15, 2)->nullable();
            $table->enum('stade', ['premiere_instance', 'appel', 'cassation'])->default('premiere_instance');
            $table->enum('statut', ['en_cours', 'suspendu', 'cloture'])->default('en_cours');
            $table->foreignId('avocat_id')->nullable()->constrained('avocats')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users');
            $table->date('date_creation')->default(now());
            $table->date('date_cloture')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dossiers');
    }
};