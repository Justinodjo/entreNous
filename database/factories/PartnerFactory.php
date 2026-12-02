<?php

namespace Database\Factories;

use App\Enums\PartnerType;
use App\Models\Partner;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Partner> */
class PartnerFactory extends Factory
{
    protected $model = Partner::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'type' => PartnerType::Restaurant,
            'address' => fake()->streetAddress(),
            'city' => 'Cotonou',
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function sponsor(): static
    {
        return $this->state(['type' => PartnerType::Partner]);
    }
}
