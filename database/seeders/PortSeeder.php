<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Port;
use Illuminate\Support\Facades\DB;

class PortSeeder extends Seeder
{
    public function run(): void
    {
        // Supprimer les anciens ports
        Port::truncate();
        
        $ports = [
            [
                'nom' => 'Safi Ville',
                'code' => 'SAF-VIL',
                'ville' => 'Safi',
                'region' => 'Marrakech-Safi',
                'is_active' => true,
                'description' => 'Port historique de Safi'
            ],
            [
                'nom' => 'Safi Atlantique',
                'code' => 'SAF-ATL',
                'ville' => 'Safi',
                'region' => 'Marrakech-Safi',
                'is_active' => true,
                'description' => 'Port moderne de Safi'
            ],
            [
                'nom' => 'Ancienne Souiria',
                'code' => 'SOU',
                'ville' => 'Safi',
                'region' => 'Marrakech-Safi',
                'is_active' => true,
                'description' => 'Ancien port de pêche'
            ],
            [
                'nom' => 'Essaouira',
                'code' => 'ESS',
                'ville' => 'Essaouira',
                'region' => 'Marrakech-Safi',
                'is_active' => true,
                'description' => 'Port touristique d\'Essaouira'
            ],
        ];

        foreach ($ports as $port) {
            Port::create($port);
        }

        $this->command->info('✅ ' . count($ports) . ' ports créés avec succès !');
        
        // Afficher les ports créés
        $this->command->info('Liste des ports:');
        foreach (Port::all() as $port) {
            $this->command->info("  - {$port->nom} ({$port->code})");
        }
    }
}