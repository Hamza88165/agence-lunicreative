<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Désactive les vérifications de clés étrangères
        // pour que truncate() fonctionne sans erreur de contrainte
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $this->call([
            SettingsSeeder::class,      // 1. Paramètres globaux du site
            ServicesSeeder::class,      // 2. 6 services (utilisés dans le header aussi)
            ClientsSeeder::class,       // 3. 22 logos clients
            RealisationsSeeder::class,  // 4. 37 réalisations avec catégories
            AdminSeeder::class,         // 5. Administrateur
        ]);

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}