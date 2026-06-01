<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;
use App\Models\Port;
use App\Models\User;
use Illuminate\Support\Str;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        // Supprimer les anciens clients
        Client::truncate();
        
        // Récupérer les ports existants
        $ports = Port::all();
        
        if ($ports->isEmpty()) {
            $this->command->error('❌ Aucun port trouvé !');
            $this->command->info('Veuillez exécuter d\'abord: php artisan db:seed --class=PortSeeder');
            return;
        }

        $this->command->info('✅ ' . $ports->count() . ' ports trouvés');

        $adminId = User::where('role', 'admin')->first()->id ?? 1;

        // Mapper les ports par code pour faciliter l'accès
        $portsByCode = [];
        foreach ($ports as $port) {
            $portsByCode[$port->code] = $port;
        }

        $clients = [];

        // Clients pour Safi Ville
        if (isset($portsByCode['SAF-VIL'])) {
            $clients[] = [
                'port_id' => $portsByCode['SAF-VIL']->id,
                'categorie_client' => 'Administratif',
                'activite_client' => 'Transport maritime',
                'type_client' => 'Personne morale',
                'nom_client' => 'Office National des Transports',
                'telephone' => '0524123456',
                'telephone_secondaire' => '0612345678',
                'email' => 'contact@ont.ma',
                'adresse' => 'Bd Mohammed V, N°45',
                'ville' => 'Safi',
                'pays' => 'Maroc',
                'nom_responsable' => 'Ahmed Benjelloun',
                'telephone_responsable' => '0612345678',
                'email_responsable' => 'a.benjelloun@ont.ma',
                'statut' => 'Actif',
                'created_by' => $adminId,
            ];

            $clients[] = [
                'port_id' => $portsByCode['SAF-VIL']->id,
                'categorie_client' => 'Operationnel',
                'activite_client' => 'Logistique portuaire',
                'type_client' => 'Personne morale',
                'nom_client' => 'Safi Logistics Group',
                'telephone' => '0524789012',
                'telephone_secondaire' => null,
                'email' => 'info@safilogistics.ma',
                'adresse' => 'Zone Industrielle, Lot 12',
                'ville' => 'Safi',
                'pays' => 'Maroc',
                'nom_responsable' => 'Karim El Mansouri',
                'telephone_responsable' => '0678901234',
                'email_responsable' => 'k.elmansouri@safilogistics.ma',
                'statut' => 'Actif',
                'created_by' => $adminId,
            ];
        }

        // Clients pour Safi Atlantique
        if (isset($portsByCode['SAF-ATL'])) {
            $clients[] = [
                'port_id' => $portsByCode['SAF-ATL']->id,
                'categorie_client' => 'Operationnel',
                'activite_client' => 'Manutention portuaire',
                'type_client' => 'Personne morale',
                'nom_client' => 'Atlantique Manutention',
                'telephone' => '0524123456',
                'telephone_secondaire' => '0623456789',
                'email' => 'contact@atlantiquemanutention.ma',
                'adresse' => 'Quai N°3, Port Atlantique',
                'ville' => 'Safi',
                'pays' => 'Maroc',
                'nom_responsable' => 'Fatima Zahra',
                'telephone_responsable' => '0687654321',
                'email_responsable' => 'f.zahra@atlantiquemanutention.ma',
                'statut' => 'Actif',
                'created_by' => $adminId,
            ];

            $clients[] = [
                'port_id' => $portsByCode['SAF-ATL']->id,
                'categorie_client' => 'Ordinaire',
                'activite_client' => 'Commerce de poisson',
                'type_client' => 'Personne physique',
                'nom_client' => 'Mohamed El Harrak',
                'telephone' => '0687654321',
                'telephone_secondaire' => null,
                'email' => 'm.elharrak@gmail.com',
                'adresse' => 'Rue des Pêcheurs, N°8',
                'ville' => 'Safi',
                'pays' => 'Maroc',
                'nom_responsable' => null,
                'telephone_responsable' => null,
                'email_responsable' => null,
                'statut' => 'Actif',
                'created_by' => $adminId,
            ];
        }

        // Clients pour Ancienne Souiria
        if (isset($portsByCode['SOU'])) {
            $clients[] = [
                'port_id' => $portsByCode['SOU']->id,
                'categorie_client' => 'Administratif',
                'activite_client' => 'Douanes marocaines',
                'type_client' => 'Personne morale',
                'nom_client' => 'Administration des Douanes',
                'telephone' => '0524567890',
                'telephone_secondaire' => null,
                'email' => 'contact@douanes.gov.ma',
                'adresse' => 'Place de l\'Administration',
                'ville' => 'Safi',
                'pays' => 'Maroc',
                'nom_responsable' => 'Nadia Fikri',
                'telephone_responsable' => '0699887766',
                'email_responsable' => 'n.fikri@douanes.gov.ma',
                'statut' => 'Actif',
                'created_by' => $adminId,
            ];

            $clients[] = [
                'port_id' => $portsByCode['SOU']->id,
                'categorie_client' => 'Operationnel',
                'activite_client' => 'Conservation de poisson',
                'type_client' => 'Personne morale',
                'nom_client' => 'Souiria Industries',
                'telephone' => '0524789012',
                'telephone_secondaire' => '0644332211',
                'email' => 'contact@souiriaindustries.ma',
                'adresse' => 'Zone Artisanale, Lot 5',
                'ville' => 'Safi',
                'pays' => 'Maroc',
                'nom_responsable' => 'Rachid Amrani',
                'telephone_responsable' => '0611122233',
                'email_responsable' => 'r.amrani@souiriaindustries.ma',
                'statut' => 'Suspendu',
                'created_by' => $adminId,
            ];
        }

        // Clients pour Essaouira
        if (isset($portsByCode['ESS'])) {
            $clients[] = [
                'port_id' => $portsByCode['ESS']->id,
                'categorie_client' => 'Operationnel',
                'activite_client' => 'Tourisme nautique',
                'type_client' => 'Personne morale',
                'nom_client' => 'Essaouira Nautique',
                'telephone' => '0524478912',
                'telephone_secondaire' => '0677889911',
                'email' => 'info@essaouiranautique.ma',
                'adresse' => 'Marina d\'Essaouira',
                'ville' => 'Essaouira',
                'pays' => 'Maroc',
                'nom_responsable' => 'Leila Benjelloun',
                'telephone_responsable' => '0699887766',
                'email_responsable' => 'l.benjelloun@essaouiranautique.ma',
                'statut' => 'Actif',
                'created_by' => $adminId,
            ];

            $clients[] = [
                'port_id' => $portsByCode['ESS']->id,
                'categorie_client' => 'Ordinaire',
                'activite_client' => 'Pêche artisanale',
                'type_client' => 'Personne physique',
                'nom_client' => 'Hassan Ait Mansour',
                'telephone' => '0655443322',
                'telephone_secondaire' => null,
                'email' => 'hassan.ait@gmail.com',
                'adresse' => 'Quai des Pêcheurs',
                'ville' => 'Essaouira',
                'pays' => 'Maroc',
                'nom_responsable' => null,
                'telephone_responsable' => null,
                'email_responsable' => null,
                'statut' => 'Inactif',
                'created_by' => $adminId,
            ];
        }

        // Créer les clients
        foreach ($clients as $client) {
            Client::create($client);
        }

        $this->command->info('✅ ' . count($clients) . ' clients créés avec succès !');
    }
}