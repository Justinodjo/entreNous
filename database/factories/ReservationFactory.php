<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Models\Dinner;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Reservation> */
class ReservationFactory extends Factory
{
    protected $model = Reservation::class;

    public function definition(): array
    {
        return [
            'reference' => 'EN-'.fake()->unique()->numerify('####'),
            'dinner_id' => Dinner::factory(),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'job_title' => 'Directeur',
            'company' => fake()->company(),
            'phone' => '+22997000000',
            'email' => fake()->unique()->safeEmail(),
            'challenge' => 'Recruter et fidéliser les bons profils.',
            'dietary_notes' => null,
            'payment_method' => PaymentMethod::MtnMomo,
            'payment_status' => PaymentStatus::Pending,
            'status' => ReservationStatus::Pending,
            'price_fcfa' => 35000,
            'service_fee_fcfa' => 0,
            'total_fcfa' => 35000,
            'access_token' => Str::random(40),
            'confidentiality_accepted_at' => now(),
        ];
    }

    public function cancelled(): static
    {
        return $this->state([
            'status' => ReservationStatus::Cancelled,
            'cancelled_at' => now(),
        ]);
    }

    public function confirmed(): static
    {
        return $this->state([
            'status' => ReservationStatus::Confirmed,
            'payment_status' => PaymentStatus::Paid,
            'confirmed_at' => now(),
        ]);
    }
}
