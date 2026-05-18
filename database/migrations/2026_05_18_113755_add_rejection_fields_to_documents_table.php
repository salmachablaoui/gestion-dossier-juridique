<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('documents', function (Blueprint $table) {
            // Ajouter les champs pour la gestion des rejets
            if (!Schema::hasColumn('documents', 'rejecteur_id')) {
                $table->foreignId('rejecteur_id')->nullable()->constrained('users');
            }
            
            if (!Schema::hasColumn('documents', 'date_rejet')) {
                $table->timestamp('date_rejet')->nullable();
            }
            
            if (!Schema::hasColumn('documents', 'motif_rejet')) {
                $table->text('motif_rejet')->nullable();
            }
            
            // Ajouter la colonne date_validation si elle n'existe pas
            if (!Schema::hasColumn('documents', 'date_validation')) {
                $table->timestamp('date_validation')->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('documents', function (Blueprint $table) {
            if (Schema::hasColumn('documents', 'rejecteur_id')) {
                $table->dropForeign(['rejecteur_id']);
                $table->dropColumn('rejecteur_id');
            }
            
            if (Schema::hasColumn('documents', 'date_rejet')) {
                $table->dropColumn('date_rejet');
            }
            
            if (Schema::hasColumn('documents', 'motif_rejet')) {
                $table->dropColumn('motif_rejet');
            }
        });
    }
};