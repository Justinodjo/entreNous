<?php

namespace Database\Factories;

use App\Enums\DinnerStatus;
use App\Models\Dinner;
use App\Models\Partner;
use App\Models\Sector;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Dinner> */
class DinnerFactory extends Factory
{
    protected $model = Dinner::class;

    public function definition(): array
    {
        $title = 'Les '.fake()->unique()->word();

        return [
            'sector_id' => Sector::factory(),
            'partner_id' => Partner::factory(),
            'title' => $title,
            'title_accent' => 'à table',
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999),
            'headline' => 'Douze professionnels, un chef, une soirée.',
            'intro' => fake()->paragraph(),
            'chef_name' => fake()->name(),
            'starts_at' => now()->addDays(30)->setTime(19, 30),
            'capacity' => 12,
            'price_fcfa' => 35000,
            'status' => DinnerStatus::Published,
            'audience' => ['Médecins', 'Pharmaciens'],
            'program' => [
                ['time' => '19 h 00', 'label' => 'Accueil et dégustation'],
                ['time' => '22 h 00', 'label' => 'Engagements et mise en relation'],
            ],
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => DinnerStatus::Draft]);
    }

    public function archived(): static
    {
        return $this->state(['status' => DinnerStatus::Archived]);
    }

    public function past(): static
    {
        return $this->state(['starts_at' => now()->subDays(20)->setTime(19, 30)]);
    }

    public function capacity(int $capacity): static
    {
        return $this->state(['capacity' => $capacity]);
    }
}
