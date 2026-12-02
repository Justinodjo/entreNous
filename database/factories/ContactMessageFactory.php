<?php

namespace Database\Factories;

use App\Enums\ContactSubject;
use App\Enums\MessageSource;
use App\Enums\MessageStatus;
use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ContactMessage> */
class ContactMessageFactory extends Factory
{
    protected $model = ContactMessage::class;

    public function definition(): array
    {
        return [
            'source' => MessageSource::Contact,
            'subject' => ContactSubject::Question,
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'message' => fake()->paragraph(),
            'status' => MessageStatus::New,
        ];
    }
}
