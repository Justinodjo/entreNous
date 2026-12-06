<?php

namespace Database\Seeders;

use App\Models\Sector;
use Illuminate\Database\Seeder;

class SectorSeeder extends Seeder
{
    /** Secteurs de la maquette (page d'accueil et filtres de la page Les dîners). */
    public function run(): void
    {
        // Ordre retour client : Communication en tête, Entrepreneurs en fin de liste, puis Cadres dirigeants.
        $sectors = [
            ['Communication', null, 'communication', 'communication'],
            ['Santé', null, 'sante', 'health'],
            ['Finance', null, 'finance', 'finance'],
            ['Numérique', null, 'numerique', 'digital'],
            ['BTP', null, 'btp', 'building'],
            ['Agro', null, 'agro', 'agro'],
            ['Juridique', null, 'juridique', 'legal'],
            ['Industries culturelles et créatives', 'Culture & création', 'culture-creation', 'culture'],
            ['Entrepreneurs', null, 'entrepreneurs', 'briefcase'],
            ['Cadres dirigeants', null, 'cadres-dirigeants', 'executive'],
        ];

        foreach ($sectors as $i => [$name, $short, $slug, $icon]) {
            Sector::updateOrCreate(['slug' => $slug], [
                'name' => $name,
                'short_name' => $short,
                'icon' => $icon,
                'sort_order' => $i + 1,
            ]);
        }
    }
}