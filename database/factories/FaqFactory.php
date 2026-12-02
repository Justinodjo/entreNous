<?php

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Faq> */
class FaqFactory extends Factory
{
    protected $model = Faq::class;

    public function definition(): array
    {
        return [
            'question' => rtrim(fake()->sentence(6), '.').' ?',
            'answer' => fake()->paragraph(),
            'sort_order' => 0,
            'is_visible' => true,
        ];
    }
}
