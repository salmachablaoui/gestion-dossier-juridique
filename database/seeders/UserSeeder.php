<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Supprimer d'abord les utilisateurs existants avec ces emails
        User::whereIn('email', [
            'admin@anp.ma',
            'juriste@anp.ma',
            'scan@anp.ma'
        ])->delete();
        
        $users = [
            [
                'name' => 'Admin ANP',
                'email' => 'admin@anp.ma',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Juriste Principal',
                'email' => 'juriste@anp.ma',
                'password' => Hash::make('Juriste123!'),
                'role' => 'juriste',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Responsable Scan',
                'email' => 'scan@anp.ma',
                'password' => Hash::make('Scan123!'),
                'role' => 'responsable_scan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
        
        $this->command->info('✅ Utilisateurs créés avec succès !');
        $this->command->info('📧 admin@anp.ma / Admin123!');
        $this->command->info('📧 juriste@anp.ma / Juriste123!');
        $this->command->info('📧 scan@anp.ma / Scan123!');
    }
}