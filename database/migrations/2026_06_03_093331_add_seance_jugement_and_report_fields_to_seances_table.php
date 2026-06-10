<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddSeanceJugementAndReportFieldsToSeancesTable extends Migration
{
    public function up()
    {
        // Vérifier si la table seances existe
        if (!Schema::hasTable('seances')) {
            return;
        }
        
        Schema::table('seances', function (Blueprint $table) {
            // Vérifier si la colonne n'existe pas avant de l'ajouter
            if (!Schema::hasColumn('seances', 'jugement')) {
                $table->text('jugement')->nullable();
            }
            
            if (!Schema::hasColumn('seances', 'pieces_jointes')) {
                $table->json('pieces_jointes')->nullable();
            }
            
            if (!Schema::hasColumn('seances', 'date_realisation')) {
                $table->timestamp('date_realisation')->nullable();
            }
            
            if (!Schema::hasColumn('seances', 'nouvelle_date')) {
                $table->date('nouvelle_date')->nullable();
            }
            
            if (!Schema::hasColumn('seances', 'motif_report')) {
                $table->string('motif_report')->nullable();
            }
            
            if (!Schema::hasColumn('seances', 'motif_report_detail')) {
                $table->text('motif_report_detail')->nullable();
            }
            
            if (!Schema::hasColumn('seances', 'date_report')) {
                $table->timestamp('date_report')->nullable();
            }
            
            if (!Schema::hasColumn('seances', 'reporte_par')) {
                $table->unsignedBigInteger('reporte_par')->nullable();
            }
        });
        
        // Ajouter la foreign key séparément (pour PostgreSQL)
        try {
            // Vérifier si la foreign key n'existe pas déjà
            $foreignKeyExists = DB::select("
                SELECT 1 
                FROM information_schema.table_constraints 
                WHERE constraint_type = 'FOREIGN KEY' 
                AND table_name = 'seances' 
                AND constraint_name = 'seances_reporte_par_foreign'
            ");
            
            if (empty($foreignKeyExists) && Schema::hasColumn('seances', 'reporte_par')) {
                Schema::table('seances', function (Blueprint $table) {
                    $table->foreign('reporte_par')
                        ->references('id')
                        ->on('users')
                        ->onDelete('set null');
                });
            }
        } catch (\Exception $e) {
            // Ignorer l'erreur si la foreign key existe déjà
        }
    }
    
    public function down()
    {
        Schema::table('seances', function (Blueprint $table) {
            // Vérifier si la foreign key existe avant de la supprimer (pour PostgreSQL)
            try {
                $foreignKeyExists = DB::select("
                    SELECT 1 
                    FROM information_schema.table_constraints 
                    WHERE constraint_type = 'FOREIGN KEY' 
                    AND table_name = 'seances' 
                    AND constraint_name = 'seances_reporte_par_foreign'
                ");
                
                if (!empty($foreignKeyExists)) {
                    $table->dropForeign(['reporte_par']);
                }
            } catch (\Exception $e) {
                // Ignorer l'erreur
            }
            
            // Supprimer les colonnes
            $columns = ['jugement', 'pieces_jointes', 'date_realisation', 'nouvelle_date', 
                       'motif_report', 'motif_report_detail', 'date_report', 'reporte_par'];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('seances', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}