<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dossiers', function (Blueprint $table) {
            if (!Schema::hasColumn('dossiers', 'motif_cloture')) {
                $table->text('motif_cloture')->nullable()->after('date_cloture');
            }
            if (!Schema::hasColumn('dossiers', 'decision_finale')) {
                $table->text('decision_finale')->nullable()->after('motif_cloture');
            }
        });
    }

    public function down(): void
    {
        Schema::table('dossiers', function (Blueprint $table) {
            $table->dropColumn(['motif_cloture', 'decision_finale']);
        });
    }
};