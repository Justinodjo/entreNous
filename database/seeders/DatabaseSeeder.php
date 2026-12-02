<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Données indispensables au fonctionnement (idempotentes).
        $this->call([
            SectorSeeder::class,
            AdminUserSeeder::class,
            FaqSeeder::class,
        ]);

        // Données de démonstration : uniquement en environnement local. Ne jamais les charger en production.
        if (app()->environment('local')) {
            $this->call(DemoSeeder::class);
        }
    }
}
