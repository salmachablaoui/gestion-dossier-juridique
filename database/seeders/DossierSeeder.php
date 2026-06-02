<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dossier;
use App\Models\User;
use App\Models\Avocat;
use Carbon\Carbon;

class DossierSeeder extends Seeder
{
    public function run(): void
    {
        $avocats = Avocat::all();
        
        // CORRECTION : Utiliser le bon nom de rôle 'juriste' au lieu de 'jurist'
        $adminId = User::where('role', 'admin')->first()->id ?? 1;
        $juristeId = User::where('role', 'juriste')->first()->id ?? 1;
        
        // Afficher les IDs pour debug
        $this->command->info("Admin ID: {$adminId}");
        $this->command->info("Juriste ID: {$juristeId}");

        $dossiers = [
        
            
            // DOSSIERS CRÉÉS PAR LE JURISTE (3 dossiers)
            [
                'numero_dossier' => 'DOS-2024-0004',
                'affaire' => 'Accident du travail',
                'objet_litige' => 'Indemnisation d\'un agent portuaire suite à accident du travail',
                'enjeu_financier' => '850 000 DH',
                'statut' => 'cloture',
                'avocat_id' => $avocats[3]->id ?? null,
                'created_by' => $juristeId,  // ← ICI : créé par le JURISTE
                'date_creation' => Carbon::create(2024, 1, 20),
                'date_cloture' => Carbon::create(2024, 5, 15),
                'motif_cloture' => 'Transaction à l\'amiable',
                'decision_finale' => 'Indemnisation accordée à l\'agent',
                'notes' => 'Dossier clôturé suite à accord transactionnel',
                // Partie adverse : Client existant
                'partie_adverse_id' => 3,
                'partie_adverse_nom' => null,
                'partie_adverse_infos' => null,
            ],
            [
                'numero_dossier' => 'DOS-2024-0006',
                'affaire' => 'Location commerciale',
                'objet_litige' => 'Résiliation abusive de bail commercial',
                'enjeu_financier' => '1 200 000 DH',
                'statut' => 'en_cours',
                'avocat_id' => $avocats[0]->id ?? null,
                'created_by' => $juristeId,  // ← ICI : créé par le JURISTE
                'date_creation' => Carbon::create(2024, 5, 8),
                'date_cloture' => null,
                'motif_cloture' => null,
                'decision_finale' => null,
                'notes' => 'Expertise judiciaire en cours',
                // Partie adverse : Nouveau client
                'partie_adverse_id' => null,
                'partie_adverse_nom' => 'M. Rachid El Mansouri',
                'partie_adverse_infos' => null,
            ],
            [
                'numero_dossier' => 'DOS-2024-0007',
                'affaire' => 'Retard de paiement fournisseur',
                'objet_litige' => 'Non-respect des délais de paiement par un fournisseur de services',
                'enjeu_financier' => '4 500 000 DH',
                'statut' => 'en_cours',
                'avocat_id' => $avocats[1]->id ?? null,
                'created_by' => $juristeId,  // ← ICI : créé par le JURISTE
                'date_creation' => Carbon::create(2024, 6, 2),
                'date_cloture' => null,
                'motif_cloture' => null,
                'decision_finale' => null,
                'notes' => 'Mise en demeure envoyée. Délai de réponse : 15 jours',
                // Partie adverse : Partie externe
                'partie_adverse_id' => null,
                'partie_adverse_nom' => null,
                'partie_adverse_infos' => 'Société Marine Logistique SA - Représentée par Me Dupont',
            ],
        ];

        foreach ($dossiers as $dossier) {
            Dossier::create($dossier);
        }

        $this->command->info('✅ 7 dossiers créés avec succès !');
        $this->command->info('   - Dossiers JURISTE : 3');
        $this->command->info('');
        $this->command->info('📊 Types de partie adverse :');
        $this->command->info('   - Client existant : DOS-2024-0001, DOS-2024-0003, DOS-2024-0004');
        $this->command->info('   - Nouveau client : DOS-2024-0002, DOS-2024-0006');
        $this->command->info('   - Partie externe : DOS-2024-0005, DOS-2024-0007');
    }
}