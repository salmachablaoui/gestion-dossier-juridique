<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('seances', function (Blueprint $table) {
            if (!Schema::hasColumn('seances', 'jugement')) {
                $table->text('jugement')->nullable()->after('decision');
            }
            if (!Schema::hasColumn('seances', 'pieces_jointes')) {
                $table->json('pieces_jointes')->nullable()->after('jugement');
            }
            if (!Schema::hasColumn('seances', 'date_report')) {
                $table->timestamp('date_report')->nullable()->after('pieces_jointes');
            }
            if (!Schema::hasColumn('seances', 'motif_report')) {
                $table->string('motif_report')->nullable()->after('date_report');
            }
            if (!Schema::hasColumn('seances', 'reporte_par')) {
                $table->foreignId('reporte_par')->nullable()->constrained('users')->nullOnDelete()->after('motif_report');
            }
            if (!Schema::hasColumn('seances', 'date_realisation')) {
                $table->timestamp('date_realisation')->nullable()->after('reporte_par');
            }
        });
    }

    public function down()
    {
        Schema::table('seances', function (Blueprint $table) {
            $table->dropColumn([
                'jugement',
                'pieces_jointes',
                'date_report',
                'motif_report',
                'reporte_par',
                'date_realisation'
            ]);
        });
    }
};