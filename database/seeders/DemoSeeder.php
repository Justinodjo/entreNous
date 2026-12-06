<?php

namespace Database\Seeders;

use App\Enums\PartnerType;
use App\Models\Dinner;
use App\Models\Partner;
use App\Models\Reservation;
use App\Models\Sector;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

/**
 * DONNÉES DE DÉMONSTRATION (fictives) pour visualiser l'application en local.
 * Remplace les placeholders de la maquette ([Restaurant hôte], [PRIX], [Témoignage]...).
 * À ne JAMAIS charger en production : lancer « php artisan db:seed --class=DemoSeeder » uniquement en local.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        Setting::put('contact_phone', '+229 00 00 00 00');
        Setting::put('contact_email', 'contact@entre-nous.example');
        Setting::put('contact_location', 'Cotonou, Bénin');

        $resto = [
            Partner::firstOrCreate(['name' => 'Restaurant Démo Lagune'], ['type' => PartnerType::Restaurant, 'address' => 'Quartier Haie Vive', 'city' => 'Cotonou', 'sort_order' => 1]),
            Partner::firstOrCreate(['name' => 'Restaurant Démo Palmeraie'], ['type' => PartnerType::Restaurant, 'address' => 'Quartier Fidjrossè', 'city' => 'Cotonou', 'sort_order' => 2]),
        ];
        foreach (['Partenaire Démo A', 'Partenaire Démo B', 'Partenaire Démo C'] as $i => $name) {
            Partner::firstOrCreate(['name' => $name], ['type' => PartnerType::Partner, 'sort_order' => 10 + $i]);
        }

        $sector = fn (string $slug) => Sector::where('slug', $slug)->firstOrFail();
        $images = ['assets/img/ambiance-verres.jpg', 'assets/img/table-dressee.jpg', 'assets/img/grande-salle.jpg'];

        $upcoming = [
            ['Les soignants', 'sante', 20, 35000],
            ['Les entrepreneurs', 'entrepreneurs', 34, 35000],
            ['Les juristes', 'juridique', 48, 35000],
            ['Les bâtisseurs du numérique', 'numerique', 62, 35000],
            ['Les financiers', 'finance', 27, 35000],
        ];

        foreach ($upcoming as $i => [$title, $slug, $days, $price]) {
            $dinner = Dinner::firstOrCreate(['slug' => str($title)->slug()->toString().'-demo'], [
                'sector_id' => $sector($slug)->id,
                'partner_id' => $resto[$i % 2]->id,
                'title' => $title,
                'title_accent' => 'à table',
                'headline' => 'Quinze professionnels, un chef, une soirée.',
                'intro' => 'Venez partager vos défis du quotidien avec des pairs qui les vivent aussi, et repartez avec des solutions concrètes. Ce qui se dit à table reste entre nous.',
                'chef_name' => 'Chef Démo',
                'starts_at' => now()->addDays($days)->setTime(19, 30),
                'capacity' => 12,
                'price_fcfa' => $price,
                'status' => 'published',
                'audience' => ['Dirigeants', 'Cadres', 'Indépendants', 'Responsables de structures'],
            ]);

            // Le dîner « Finance » est complet pour démontrer la liste d'attente.
            if ($slug === 'finance' && $dinner->reservations()->count() === 0) {
                Reservation::factory()->count(12)->confirmed()->create([
                    'dinner_id' => $dinner->id,
                    'price_fcfa' => $price,
                    'total_fcfa' => $price,
                ]);
            }
        }

        $past = [
            ['Les juristes', 'juridique', 40, 11],
            ['Les soignants', 'sante', 75, 12],
            ['Les entrepreneurs', 'entrepreneurs', 110, 10],
        ];
        foreach ($past as $i => [$title, $slug, $daysAgo, $guests]) {
            Dinner::firstOrCreate(['slug' => str($title)->slug()->toString().'-passe-demo-'.$i], [
                'sector_id' => $sector($slug)->id,
                'partner_id' => $resto[$i % 2]->id,
                'title' => $title,
                'title_accent' => 'à table',
                'starts_at' => now()->subDays($daysAgo)->setTime(19, 30),
                'capacity' => 12,
                'price_fcfa' => 35000,
                'status' => 'published',
                'attendees_count' => $guests,
                'recap' => 'Texte de démonstration : grands thèmes abordés et solutions issues de la soirée.',
                'cover_image' => $images[$i % 3],
            ]);
        }

        foreach ([
            ['Awa K.', 'Directrice de clinique', 'sante'],
            ['Koffi M.', 'Fondateur', 'entrepreneurs'],
            ['Nadège T.', 'Avocate associée', 'juridique'],
        ] as [$name, $role, $slug]) {
            Testimonial::firstOrCreate(['author_name' => $name, 'author_role' => $role], [
                'sector_id' => $sector($slug)->id,
                'quote' => 'Témoignage de démonstration : une soirée utile, des échanges francs et des contacts précieux.',
                'status' => 'approved',
                'published_at' => now(),
            ]);
        }
    }
}