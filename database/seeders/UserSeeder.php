<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Supprimer les anciens utilisateurs
        User::truncate();
        
        $users = [
            [
                'name' => 'Admin ANP',
                'email' => 'admin@anp.ma',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Juriste Principal',
                'email' => 'juriste@anp.ma',  // Modifié: jurist@ → juriste@
                'password' => Hash::make('password123'),
                'role' => 'juriste',  // Modifié: 'jurist' → 'juriste'
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Responsable Scan',
                'email' => 'scan@anp.ma',
                'password' => Hash::make('password123'),
                'role' => 'responsable_scan',  // Modifié: 'resposcan' → 'responsable_scan'
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
        
        $this->command->info('✅ Utilisateurs créés avec succès !');
        $this->command->info('📧 admin@anp.ma / password123 (role: admin)');
        $this->command->info('📧 juriste@anp.ma / password123 (role: juriste)');
        $this->command->info('📧 scan@anp.ma / password123 (role: responsable_scan)');
    }
}