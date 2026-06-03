<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dossiers', function (Blueprint $table) {
            if (!Schema::hasColumn('dossiers', 'motif_suspension')) {
                $table->text('motif_suspension')->nullable()->after('notes');
            }
            if (!Schema::hasColumn('dossiers', 'date_suspension')) {
                $table->date('date_suspension')->nullable()->after('motif_suspension');
            }
        });
    }

    public function down(): void
    {
        Schema::table('dossiers', function (Blueprint $table) {
            $table->dropColumn(['motif_suspension', 'date_suspension']);
        });
    }
};