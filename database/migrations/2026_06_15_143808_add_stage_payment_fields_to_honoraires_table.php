<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('honoraires', function (Blueprint $table) {
            // Supprimer les anciens champs s'ils existent
            $colonnesASupprimer = [
                'montant_tranche_1', 'montant_tranche_2',
                'paye_tranche_1', 'paye_tranche_2',
            ];
            foreach ($colonnesASupprimer as $col) {
                if (Schema::hasColumn('honoraires', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('honoraires', function (Blueprint $table) {
            // Montants calculés par stade
            if (!Schema::hasColumn('honoraires', 'montant_premiere_instance')) {
                $table->decimal('montant_premiere_instance', 15, 2)->default(0)->after('reste_a_payer');
            }
            if (!Schema::hasColumn('honoraires', 'montant_appel')) {
                $table->decimal('montant_appel', 15, 2)->default(0)->after('montant_premiere_instance');
            }
            if (!Schema::hasColumn('honoraires', 'montant_cassation')) {
                $table->decimal('montant_cassation', 15, 2)->default(0)->after('montant_appel');
            }

            // Paiements par stade (T1 = début de stade, T2 = clôture de stade)
            if (!Schema::hasColumn('honoraires', 'paye_premiere_instance_t1')) {
                $table->decimal('paye_premiere_instance_t1', 15, 2)->default(0)->after('montant_cassation');
            }
            if (!Schema::hasColumn('honoraires', 'paye_premiere_instance_t2')) {
                $table->decimal('paye_premiere_instance_t2', 15, 2)->default(0)->after('paye_premiere_instance_t1');
            }
            if (!Schema::hasColumn('honoraires', 'paye_appel_t1')) {
                $table->decimal('paye_appel_t1', 15, 2)->default(0)->after('paye_premiere_instance_t2');
            }
            if (!Schema::hasColumn('honoraires', 'paye_appel_t2')) {
                $table->decimal('paye_appel_t2', 15, 2)->default(0)->after('paye_appel_t1');
            }
            if (!Schema::hasColumn('honoraires', 'paye_cassation_t1')) {
                $table->decimal('paye_cassation_t1', 15, 2)->default(0)->after('paye_appel_t2');
            }
            if (!Schema::hasColumn('honoraires', 'paye_cassation_t2')) {
                $table->decimal('paye_cassation_t2', 15, 2)->default(0)->after('paye_cassation_t1');
            }

            // Statuts par stade
            if (!Schema::hasColumn('honoraires', 'statut_premiere_instance')) {
                $table->enum('statut_premiere_instance', ['impaye', 't1_paye', 'paye'])->default('impaye')->after('paye_cassation_t2');
            }
            if (!Schema::hasColumn('honoraires', 'statut_appel')) {
                $table->enum('statut_appel', ['inactif', 'impaye', 't1_paye', 'paye'])->default('inactif')->after('statut_premiere_instance');
            }
            if (!Schema::hasColumn('honoraires', 'statut_cassation')) {
                $table->enum('statut_cassation', ['inactif', 'impaye', 't1_paye', 'paye'])->default('inactif')->after('statut_appel');
            }
        });
    }

    public function down(): void
    {
        Schema::table('honoraires', function (Blueprint $table) {
            $table->dropColumn([
                'montant_premiere_instance', 'montant_appel', 'montant_cassation',
                'paye_premiere_instance_t1', 'paye_premiere_instance_t2',
                'paye_appel_t1', 'paye_appel_t2',
                'paye_cassation_t1', 'paye_cassation_t2',
                'statut_premiere_instance', 'statut_appel', 'statut_cassation',
            ]);
        });
    }
};