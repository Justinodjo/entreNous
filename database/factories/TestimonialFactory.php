<?php

namespace Database\Factories;

use App\Enums\TestimonialStatus;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Testimonial> */
class TestimonialFactory extends Factory
{
    protected $model = Testimonial::class;

    public function definition(): array
    {
        return [
            'sector_id' => null,
            'author_name' => fake()->firstName().' '.strtoupper(fake()->randomLetter()).'.',
            'author_role' => 'Directrice générale',
            'quote' => fake()->sentence(14),
            'status' => TestimonialStatus::Pending,
            'published_at' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(['status' => TestimonialStatus::Approved, 'published_at' => now()]);
    }
}
