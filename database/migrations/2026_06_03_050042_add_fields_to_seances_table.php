<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seances', function (Blueprint $table) {
            if (!Schema::hasColumn('seances', 'heure')) {
                $table->string('heure')->nullable()->after('date_seance');
            }
            if (!Schema::hasColumn('seances', 'lieu')) {
                $table->string('lieu')->nullable()->after('heure');
            }
        });
    }

    public function down(): void
    {
        Schema::table('seances', function (Blueprint $table) {
            $table->dropColumn(['heure', 'lieu']);
        });
    }
};