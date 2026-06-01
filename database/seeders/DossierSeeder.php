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
        $adminId = User::where('role', 'admin')->first()->id ?? 1;
        $juristId = User::where('role', 'jurist')->first()->id ?? 1;

        $dossiers = [
            [
                'numero_dossier' => 'DOS-2024-0001',
                'affaire' => 'Litige foncier port de Casablanca',
                'objet_litige' => 'Conflit relatif à la propriété d\'un terrain de 5000m² dans la zone industrielle du port',
                'enjeu_financier' => '15 000 000 DH',
                'statut' => 'en_cours',
                'avocat_id' => $avocats[0]->id ?? null,
                'created_by' => $adminId,
                'date_creation' => Carbon::create(2024, 1, 15),
                'date_cloture' => null,
                'motif_cloture' => null,
                'decision_finale' => null,
                'notes' => 'Audience prévue en appel. Constitution d\'un nouvel avocat.'
            ],
            [
                'numero_dossier' => 'DOS-2024-0002',
                'affaire' => 'Contestation marché public',
                'objet_litige' => 'Contestation des résultats de l\'appel d\'offres pour l\'extension du port',
                'enjeu_financier' => '45 000 000 DH',
                'statut' => 'en_cours',
                'avocat_id' => $avocats[1]->id ?? null,
                'created_by' => $adminId,
                'date_creation' => Carbon::create(2024, 2, 10),
                'date_cloture' => null,
                'motif_cloture' => null,
                'decision_finale' => null,
                'notes' => 'En cours de médiation entre les parties'
            ],
            [
                'numero_dossier' => 'DOS-2024-0003',
                'affaire' => 'Non-paiement prestations',
                'objet_litige' => 'Litige commercial concernant le non-paiement de prestations de manutention',
                'enjeu_financier' => '2 500 000 DH',
                'statut' => 'suspendu',
                'avocat_id' => $avocats[2]->id ?? null,
                'created_by' => $adminId,
                'date_creation' => Carbon::create(2024, 3, 5),
                'date_cloture' => null,
                'motif_cloture' => null,
                'decision_finale' => null,
                'notes' => 'Procédure suspendue suite à demande de conciliation'
            ],
            [
                'numero_dossier' => 'DOS-2024-0004',
                'affaire' => 'Accident du travail',
                'objet_litige' => 'Indemnisation d\'un agent portuaire suite à accident du travail',
                'enjeu_financier' => '850 000 DH',
                'statut' => 'cloture',
                'avocat_id' => $avocats[3]->id ?? null,
                'created_by' => $juristId,
                'date_creation' => Carbon::create(2024, 1, 20),
                'date_cloture' => Carbon::create(2024, 5, 15),
                'motif_cloture' => 'Transaction à l\'amiable',
                'decision_finale' => 'Indemnisation accordée à l\'agent',
                'notes' => 'Dossier clôturé suite à accord transactionnel'
            ],
            [
                'numero_dossier' => 'DOS-2024-0005',
                'affaire' => 'Litige douanier',
                'objet_litige' => 'Contestation des droits de douane sur marchandises importées',
                'enjeu_financier' => '3 200 000 DH',
                'statut' => 'en_cours',
                'avocat_id' => $avocats[4]->id ?? null,
                'created_by' => $adminId,
                'date_creation' => Carbon::create(2024, 4, 12),
                'date_cloture' => null,
                'motif_cloture' => null,
                'decision_finale' => null,
                'notes' => 'En attente de décision du tribunal administratif'
            ],
            [
                'numero_dossier' => 'DOS-2024-0006',
                'affaire' => 'Location commerciale',
                'objet_litige' => 'Résiliation abusive de bail commercial',
                'enjeu_financier' => '1 200 000 DH',
                'statut' => 'en_cours',
                'avocat_id' => $avocats[0]->id ?? null,
                'created_by' => $juristId,
                'date_creation' => Carbon::create(2024, 5, 8),
                'date_cloture' => null,
                'motif_cloture' => null,
                'decision_finale' => null,
                'notes' => 'Expertise judiciaire en cours'
            ]
        ];

        foreach ($dossiers as $dossier) {
            Dossier::create($dossier);
        }

        $this->command->info('✅ 6 dossiers créés avec succès !');
    }
}