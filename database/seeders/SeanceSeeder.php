<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Seance;
use App\Models\Dossier;
use App\Models\Stade;
use Carbon\Carbon;

class SeanceSeeder extends Seeder
{
    public function run(): void
    {
        $dossiers = Dossier::all();
        
        // Récupérer les stades pour chaque dossier
        $stadesParDossier = [];
        foreach ($dossiers as $dossier) {
            $stadesParDossier[$dossier->id] = $dossier->stades->pluck('id')->toArray();
        }

        $seances = [
            // Séances pour Dossier 1 (DOS-2024-0001)
            [
                'dossier_id' => $dossiers[0]->id ?? null,
                'stade_id' => isset($stadesParDossier[$dossiers[0]->id][0]) ? $stadesParDossier[$dossiers[0]->id][0] : null,
                'date_seance' => Carbon::create(2024, 3, 15),
                'heure' => '10:00:00',
                'lieu' => 'Tribunal de Casablanca - 1ère chambre',
                'description' => 'Audience de plaidoirie',
                'decision' => 'Renvoi au 15/04/2024',
                'notes' => 'Présence de l\'avocat et des parties',
                'statut' => 'realisee'
            ],
            [
                'dossier_id' => $dossiers[0]->id ?? null,
                'stade_id' => isset($stadesParDossier[$dossiers[0]->id][1]) ? $stadesParDossier[$dossiers[0]->id][1] : null,
                'date_seance' => Carbon::create(2024, 6, 10),
                'heure' => '14:30:00',
                'lieu' => 'Cour d\'Appel de Casablanca',
                'description' => 'Audience en appel',
                'decision' => 'En attente de délibéré',
                'notes' => 'Date reportée suite à demande',
                'statut' => 'programmee'
            ],
            // Séances pour Dossier 2 (DOS-2024-0002)
            [
                'dossier_id' => $dossiers[1]->id ?? null,
                'stade_id' => isset($stadesParDossier[$dossiers[1]->id][0]) ? $stadesParDossier[$dossiers[1]->id][0] : null,
                'date_seance' => Carbon::create(2024, 4, 5),
                'heure' => '09:30:00',
                'lieu' => 'Tribunal Administratif de Casablanca',
                'description' => 'Audience de médiation',
                'decision' => 'Reportée à la demande des parties',
                'notes' => 'Nouvelle date à fixer',
                'statut' => 'reportee'
            ],
            [
                'dossier_id' => $dossiers[1]->id ?? null,
                'stade_id' => isset($stadesParDossier[$dossiers[1]->id][0]) ? $stadesParDossier[$dossiers[1]->id][0] : null,
                'date_seance' => Carbon::create(2024, 7, 20),
                'heure' => '11:00:00',
                'lieu' => 'Tribunal Administratif de Casablanca',
                'description' => 'Audience de jugement',
                'decision' => null,
                'notes' => 'Constitution du dossier complet',
                'statut' => 'programmee'
            ],
            // Séances pour Dossier 3 (DOS-2024-0003)
            [
                'dossier_id' => $dossiers[2]->id ?? null,
                'stade_id' => isset($stadesParDossier[$dossiers[2]->id][0]) ? $stadesParDossier[$dossiers[2]->id][0] : null,
                'date_seance' => Carbon::create(2024, 5, 12),
                'heure' => '10:00:00',
                'lieu' => 'Tribunal de Commerce de Casablanca',
                'description' => 'Audience de conciliation',
                'decision' => 'Sursis à statuer',
                'notes' => 'En attente de pièces complémentaires',
                'statut' => 'realisee'
            ],
            // Séances pour Dossier 4 (DOS-2024-0004) - Clôturé
            [
                'dossier_id' => $dossiers[3]->id ?? null,
                'stade_id' => isset($stadesParDossier[$dossiers[3]->id][0]) ? $stadesParDossier[$dossiers[3]->id][0] : null,
                'date_seance' => Carbon::create(2024, 3, 10),
                'heure' => '14:00:00',
                'lieu' => 'Tribunal de Première Instance de Safi',
                'description' => 'Audience de règlement à l\'amiable',
                'decision' => 'Transaction signée',
                'notes' => 'Dossier clôturé après accord',
                'statut' => 'realisee'
            ],
            // Séances pour Dossier 5 (DOS-2024-0005)
            [
                'dossier_id' => $dossiers[4]->id ?? null,
                'stade_id' => isset($stadesParDossier[$dossiers[4]->id][2]) ? $stadesParDossier[$dossiers[4]->id][2] : null,
                'date_seance' => Carbon::create(2024, 8, 25),
                'heure' => '09:00:00',
                'lieu' => 'Cour de Cassation, Rabat',
                'description' => 'Audience de cassation',
                'decision' => null,
                'notes' => 'Présentation des moyens de cassation',
                'statut' => 'programmee'
            ],
            // Séances pour Dossier 6 (DOS-2024-0006)
            [
                'dossier_id' => $dossiers[5]->id ?? null,
                'stade_id' => isset($stadesParDossier[$dossiers[5]->id][0]) ? $stadesParDossier[$dossiers[5]->id][0] : null,
                'date_seance' => Carbon::create(2024, 6, 18),
                'heure' => '15:30:00',
                'lieu' => 'Tribunal de Première Instance de Casablanca',
                'description' => 'Audience de première instance',
                'decision' => 'Expertise ordonnée',
                'notes' => 'Nomination d\'expert judiciaire',
                'statut' => 'realisee'
            ],
            [
                'dossier_id' => $dossiers[5]->id ?? null,
                'stade_id' => isset($stadesParDossier[$dossiers[5]->id][0]) ? $stadesParDossier[$dossiers[5]->id][0] : null,
                'date_seance' => Carbon::create(2024, 9, 22),
                'heure' => '10:00:00',
                'lieu' => 'Tribunal de Première Instance de Casablanca',
                'description' => 'Dépôt du rapport d\'expertise',
                'decision' => null,
                'notes' => 'Date à confirmer',
                'statut' => 'programmee'
            ]
        ];

        foreach ($seances as $seance) {
            if ($seance['dossier_id'] && $seance['stade_id']) {
                Seance::create($seance);
            }
        }

        $this->command->info('✅ ' . count($seances) . ' séances créées avec succès !');
    }
}