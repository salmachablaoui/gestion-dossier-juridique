<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Avocat;

class AvocatSeeder extends Seeder
{
    public function run(): void
    {
        // Nettoyer les anciens avocats
        Avocat::truncate();
        
        $avocats = [
            [
                'nom' => 'Benali',
                'prenom' => 'Ahmed',
                'email' => 'a.benali@avocat.ma',
                'telephone' => '0612345678',
                'adresse' => '123 Boulevard Mohammed V, Casablanca',
                'specialite' => 'Droit commercial',
                'numero_barreau' => 'BAR-001-2020',
                'ville' => 'Casablanca',
                'statut' => 'actif',
                'honoraire_base' => 15000.00,
                'notes' => 'Avocat spécialisé en droit commercial et maritime'
            ],
            [
                'nom' => 'Zahra',
                'prenom' => 'Fatima',
                'email' => 'f.zahra@avocat.ma',
                'telephone' => '0687654321',
                'adresse' => '45 Rue des Oliviers, Rabat',
                'specialite' => 'Droit des contrats',
                'numero_barreau' => 'BAR-002-2019',
                'ville' => 'Rabat',
                'statut' => 'actif',
                'honoraire_base' => 12000.00,
                'notes' => 'Avocate renommée en droit des contrats publics'
            ],
            [
                'nom' => 'El Fassi',
                'prenom' => 'Mohamed',
                'email' => 'm.elfassi@avocat.ma',
                'telephone' => '0611223344',
                'adresse' => '78 Avenue Hassan II, Casablanca',
                'specialite' => 'Droit maritime',
                'numero_barreau' => 'BAR-003-2021',
                'ville' => 'Casablanca',
                'statut' => 'actif',
                'honoraire_base' => 18000.00,
                'notes' => 'Spécialiste en droit maritime et douanier'
            ],
            [
                'nom' => 'El Idrissi',
                'prenom' => 'Sanaa',
                'email' => 's.elidrissi@avocat.ma',
                'telephone' => '0655443322',
                'adresse' => '12 Rue de la Liberté, Tanger',
                'specialite' => 'Droit social',
                'numero_barreau' => 'BAR-004-2018',
                'ville' => 'Tanger',
                'statut' => 'actif',
                'honoraire_base' => 10000.00,
                'notes' => 'Avocate spécialisée en droit du travail'
            ],
            [
                'nom' => 'Tazi',
                'prenom' => 'Omar',
                'email' => 'o.tazi@avocat.ma',
                'telephone' => '0677889900',
                'adresse' => '234 Boulevard de la Mer, Casablanca',
                'specialite' => 'Droit immobilier',
                'numero_barreau' => 'BAR-005-2022',
                'ville' => 'Casablanca',
                'statut' => 'actif',
                'honoraire_base' => 14000.00,
                'notes' => 'Expert en droit immobilier et construction'
            ]
        ];

        foreach ($avocats as $avocat) {
            Avocat::create($avocat);
        }

        $this->command->info('✅ ' . Avocat::count() . ' avocats créés avec succès !');
    }
}