<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::table('dossiers', function (Blueprint $table) {
            // 1. Modifier enjeu_financier de decimal à text
            $table->text('enjeu_financier')->nullable()->change();
            
            // 2. Supprimer la colonne stade
            $table->dropColumn('stade');
        });
    }

    public function down()
    {
        Schema::table('dossiers', function (Blueprint $table) {
            // 1. Remettre enjeu_financier en decimal
            $table->decimal('enjeu_financier', 10, 2)->nullable()->change();
            
            // 2. Recréer la colonne stade
            $table->enum('stade', ['premiere_instance', 'appel', 'cassation'])->nullable()->after('enjeu_financier');
        });
    }
};