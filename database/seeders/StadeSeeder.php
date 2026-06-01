<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stade;
use App\Models\Dossier;
use Carbon\Carbon;

class StadeSeeder extends Seeder
{
    public function run(): void
    {
        $dossiers = Dossier::all();

        foreach ($dossiers as $index => $dossier) {
            // Pour chaque dossier, créer des stades selon son avancement
            if ($dossier->numero_dossier === 'DOS-2024-0001') {
                // Dossier 1 - Au stade appel
                Stade::create([
                    'dossier_id' => $dossier->id,
                    'type' => 'premiere_instance',
                    'statut' => 'termine',
                    'date_debut' => Carbon::create(2024, 1, 20),
                    'date_fin' => Carbon::create(2024, 4, 10),
                    'observations' => 'Jugement rendu en première instance'
                ]);
                Stade::create([
                    'dossier_id' => $dossier->id,
                    'type' => 'appel',
                    'statut' => 'en_cours',
                    'date_debut' => Carbon::create(2024, 5, 5),
                    'date_fin' => null,
                    'observations' => 'Appel interjeté par la partie adverse'
                ]);
            } elseif ($dossier->numero_dossier === 'DOS-2024-0002') {
                // Dossier 2 - Première instance en cours
                Stade::create([
                    'dossier_id' => $dossier->id,
                    'type' => 'premiere_instance',
                    'statut' => 'en_cours',
                    'date_debut' => Carbon::create(2024, 2, 15),
                    'date_fin' => null,
                    'observations' => 'En attente de jugement'
                ]);
            } elseif ($dossier->numero_dossier === 'DOS-2024-0003') {
                // Dossier 3 - Première instance, suspendu
                Stade::create([
                    'dossier_id' => $dossier->id,
                    'type' => 'premiere_instance',
                    'statut' => 'en_cours',
                    'date_debut' => Carbon::create(2024, 3, 10),
                    'date_fin' => null,
                    'observations' => 'Procédure suspendue pour conciliation'
                ]);
            } elseif ($dossier->numero_dossier === 'DOS-2024-0004') {
                // Dossier 4 - Terminé en première instance
                Stade::create([
                    'dossier_id' => $dossier->id,
                    'type' => 'premiere_instance',
                    'statut' => 'termine',
                    'date_debut' => Carbon::create(2024, 1, 25),
                    'date_fin' => Carbon::create(2024, 5, 10),
                    'observations' => 'Transaction à l\'amiable conclue'
                ]);
            } elseif ($dossier->numero_dossier === 'DOS-2024-0005') {
                // Dossier 5 - Cassation
                Stade::create([
                    'dossier_id' => $dossier->id,
                    'type' => 'premiere_instance',
                    'statut' => 'termine',
                    'date_debut' => Carbon::create(2024, 4, 15),
                    'date_fin' => Carbon::create(2024, 7, 20),
                    'observations' => 'Jugement rendu'
                ]);
                Stade::create([
                    'dossier_id' => $dossier->id,
                    'type' => 'appel',
                    'statut' => 'termine',
                    'date_debut' => Carbon::create(2024, 8, 1),
                    'date_fin' => Carbon::create(2024, 11, 15),
                    'observations' => 'Appel rejeté'
                ]);
                Stade::create([
                    'dossier_id' => $dossier->id,
                    'type' => 'cassation',
                    'statut' => 'en_cours',
                    'date_debut' => Carbon::create(2024, 12, 10),
                    'date_fin' => null,
                    'observations' => 'Pourvoi en cassation déposé'
                ]);
            } else {
                // Dossier 6 - Première instance récent
                Stade::create([
                    'dossier_id' => $dossier->id,
                    'type' => 'premiere_instance',
                    'statut' => 'en_cours',
                    'date_debut' => Carbon::create(2024, 5, 15),
                    'date_fin' => null,
                    'observations' => 'Phase d\'instruction'
                ]);
            }
        }

        $this->command->info('✅ Stades créés avec succès !');
    }
}