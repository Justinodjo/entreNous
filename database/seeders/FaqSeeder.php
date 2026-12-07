<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /** Questions de la maquette. Les placeholders [..] ont été remplacés par des textes à valider par le client. */
    public function run(): void
    {
        if (Faq::query()->exists()) {
            return;
        }

        $days = Setting::int('cancellation_days');

        $faqs = [
            ['Qui peut participer à un dîner ?', 'Les professionnels du secteur à l\'honneur ce soir-là : dirigeants, cadres, indépendants. Chaque table réunit des pairs.'],
            ['Que comprend le prix ?', 'Le dîner, la dégustation, les boissons et l\'animation de la soirée.'],
            ['Comment payer ?', 'Par MTN Mobile Money, Moov Money ou carte bancaire. Les instructions de règlement vous sont envoyées par e-mail après votre réservation.'],
        
            ['Les échanges sont-ils confidentiels ?', 'Oui. Ce qui se dit à table reste entre nous. Uniquement les photos seront diffusées.'],
        ];

        foreach ($faqs as $i => [$question, $answer]) {
            Faq::create(['question' => $question, 'answer' => $answer, 'sort_order' => $i + 1, 'is_visible' => true]);
        }
    }
}
