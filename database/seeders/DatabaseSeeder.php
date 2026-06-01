<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            PortSeeder::class,
            ClientSeeder::class,
            AvocatSeeder::class,
            DossierSeeder::class,
            StadeSeeder::class,
            HonoraireSeeder::class,
            SeanceSeeder::class,
        ]);
    }
}