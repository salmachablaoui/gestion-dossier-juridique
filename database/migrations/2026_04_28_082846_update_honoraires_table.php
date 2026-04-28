<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('honoraires', function (Blueprint $table) {
            $table->decimal('montant_verse', 15, 2)->default(0)->after('montant_paye');
            $table->decimal('reste_a_payer', 15, 2)->default(0)->after('montant_verse');
        });
    }

    public function down(): void
    {
        Schema::table('honoraires', function (Blueprint $table) {
            $table->dropColumn(['montant_verse', 'reste_a_payer']);
        });
    }
};