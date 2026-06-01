<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Honoraire;
use App\Models\Dossier;
use App\Models\Avocat;
use Carbon\Carbon;

class HonoraireSeeder extends Seeder
{
    public function run(): void
    {
        // Nettoyer les anciens honoraires
        Honoraire::truncate();
        
        $dossiers = Dossier::all();
        $avocats = Avocat::all();

        if ($dossiers->isEmpty()) {
            $this->command->error('❌ Aucun dossier trouvé ! Exécutez d\'abord DossierSeeder.');
            return;
        }

        if ($avocats->isEmpty()) {
            $this->command->error('❌ Aucun avocat trouvé ! Exécutez d\'abord AvocatSeeder.');
            return;
        }

        $this->command->info('📊 Dossiers disponibles: ' . $dossiers->count());
        $this->command->info('📊 Avocats disponibles: ' . $avocats->count());

        $honoraires = [
            [
                'dossier_index' => 0,
                'avocat_index' => 0,
                'montant_total' => 25000.00,
                'montant_paye' => 15000.00,
                'reste_a_payer' => 10000.00,
                'montant_tranche_1' => 15000.00,
                'montant_tranche_2' => 10000.00,
                'paye_tranche_1' => 15000.00,
                'paye_tranche_2' => 0,
                'statut' => 'partiel',
                'date_limite' => Carbon::create(2024, 12, 31),
                'notes' => 'Tranche 1 payée. Tranche 2 à la décision'
            ],
            [
                'dossier_index' => 1,
                'avocat_index' => 1,
                'montant_total' => 35000.00,
                'montant_paye' => 35000.00,
                'reste_a_payer' => 0,
                'montant_tranche_1' => 20000.00,
                'montant_tranche_2' => 15000.00,
                'paye_tranche_1' => 20000.00,
                'paye_tranche_2' => 15000.00,
                'statut' => 'paye',
                'date_limite' => null,
                'notes' => 'Honoraires entièrement réglés'
            ],
            [
                'dossier_index' => 2,
                'avocat_index' => 2,
                'montant_total' => 18000.00,
                'montant_paye' => 0,
                'reste_a_payer' => 18000.00,
                'montant_tranche_1' => 9000.00,
                'montant_tranche_2' => 9000.00,
                'paye_tranche_1' => 0,
                'paye_tranche_2' => 0,
                'statut' => 'impaye',
                'date_limite' => Carbon::create(2024, 10, 15),
                'notes' => 'En attente de règlement'
            ],
            [
                'dossier_index' => 3,
                'avocat_index' => 3,
                'montant_total' => 12000.00,
                'montant_paye' => 12000.00,
                'reste_a_payer' => 0,
                'montant_tranche_1' => 7000.00,
                'montant_tranche_2' => 5000.00,
                'paye_tranche_1' => 7000.00,
                'paye_tranche_2' => 5000.00,
                'statut' => 'paye',
                'date_limite' => null,
                'notes' => 'Dossier clôturé, honoraires soldés'
            ],
            [
                'dossier_index' => 4,
                'avocat_index' => 4,
                'montant_total' => 22000.00,
                'montant_paye' => 11000.00,
                'reste_a_payer' => 11000.00,
                'montant_tranche_1' => 11000.00,
                'montant_tranche_2' => 11000.00,
                'paye_tranche_1' => 11000.00,
                'paye_tranche_2' => 0,
                'statut' => 'partiel',
                'date_limite' => Carbon::create(2025, 1, 31),
                'notes' => 'Tranche 1 payée. Tranche 2 à l\'issue'
            ],
            [
                'dossier_index' => 5,
                'avocat_index' => 0,
                'montant_total' => 15000.00,
                'montant_paye' => 5000.00,
                'reste_a_payer' => 10000.00,
                'montant_tranche_1' => 10000.00,
                'montant_tranche_2' => 5000.00,
                'paye_tranche_1' => 5000.00,
                'paye_tranche_2' => 0,
                'statut' => 'partiel',
                'date_limite' => Carbon::create(2024, 11, 30),
                'notes' => 'Accompte versé'
            ]
        ];

        $compteur = 0;
        foreach ($honoraires as $honoraire) {
            $dossier = $dossiers[$honoraire['dossier_index']] ?? null;
            $avocat = $avocats[$honoraire['avocat_index']] ?? null;
            
            if ($dossier && $avocat) {
                Honoraire::create([
                    'dossier_id' => $dossier->id,
                    'avocat_id' => $avocat->id,
                    'montant_total' => $honoraire['montant_total'],
                    'montant_paye' => $honoraire['montant_paye'],
                    'reste_a_payer' => $honoraire['reste_a_payer'],
                    'montant_tranche_1' => $honoraire['montant_tranche_1'],
                    'montant_tranche_2' => $honoraire['montant_tranche_2'],
                    'paye_tranche_1' => $honoraire['paye_tranche_1'],
                    'paye_tranche_2' => $honoraire['paye_tranche_2'],
                    'statut' => $honoraire['statut'],
                    'date_limite' => $honoraire['date_limite'],
                    'notes' => $honoraire['notes'],
                ]);
                $compteur++;
            } else {
                $this->command->warn("Dossier ou avocat non trouvé pour l'honoraire " . ($compteur + 1));
            }
        }

        $this->command->info('✅ ' . $compteur . ' honoraires créés avec succès !');
    }
}