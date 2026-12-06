<?php

namespace Tests\Feature;

use App\Enums\MessageSource;
use App\Enums\TestimonialStatus;
use App\Models\Setting;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FormsTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_message_is_stored(): void
    {
        $this->post(route('contact.store'), $this->spamFields() + [
            'name' => 'Koffi Mensah', 'email' => 'koffi@example.com', 'subject' => 'question',
            'message' => 'Quelle est la date du prochain dîner santé ?',
        ])->assertSessionHasNoErrors()->assertSessionHas('status');

        $message = ContactMessage::firstOrFail();
        $this->assertSame(MessageSource::Contact, $message->source);
        $this->assertSame('koffi@example.com', $message->email);
    }

    public function test_contact_rejects_invalid_data_and_partner_subjects(): void
    {
        $this->post(route('contact.store'), $this->spamFields() + [
            'name' => '', 'email' => 'x', 'subject' => 'host_restaurant', 'message' => 'court',
        ])->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_contact_is_protected_against_spam(): void
    {
        $this->post(route('contact.store'), ['website_url' => 'x', '_t' => 'invalide', 'name' => 'Bot', 'email' => 'bot@example.com', 'subject' => 'other', 'message' => 'Message de spam automatique.'])
            ->assertSessionHasErrors('form');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_partner_request_is_stored_as_partner_message(): void
    {
        $this->post(route('partners.store'), $this->spamFields() + [
            'name' => 'Chef Exemple', 'company' => 'Restaurant Exemple', 'phone' => '+229 97 11 22 33', 'subject' => 'host_restaurant',
        ])->assertSessionHasNoErrors();

        $message = ContactMessage::firstOrFail();
        $this->assertSame(MessageSource::Partners, $message->source);
        $this->assertSame('Restaurant Exemple', $message->company);
    }

    public function test_newsletter_subscription_is_idempotent(): void
    {
        $payload = $this->spamFields() + ['email' => 'Lecteur@Example.com'];

        $this->post(route('newsletter.store'), $payload)->assertSessionHas('newsletter_status');
        $this->post(route('newsletter.store'), $payload)->assertSessionHas('newsletter_status');

        $this->assertSame(1, NewsletterSubscriber::count());
        $this->assertSame('lecteur@example.com', NewsletterSubscriber::first()->email);
    }

    public function test_submitted_testimonial_is_pending_and_not_public(): void
    {
        Setting::put('testimonials_enabled', '1');
        $this->post(route('testimonials.store'), $this->spamFields() + [
            'author_name' => 'Awa K.', 'author_role' => 'Directrice',
            'quote' => 'Une soirée enrichissante, des échanges sincères et utiles.',
            'status' => 'approved', // tentative de contournement de la modération
        ])->assertSessionHasNoErrors();

        $t = Testimonial::firstOrFail();
        $this->assertSame(TestimonialStatus::Pending, $t->status);
        $this->get(route('testimonials.index'))->assertDontSee('Une soirée enrichissante');
    }

    public function test_testimonial_validation(): void
    {
        Setting::put('testimonials_enabled', '1');
        $this->post(route('testimonials.store'), $this->spamFields() + ['author_name' => '', 'author_role' => '', 'quote' => 'trop court'])
            ->assertSessionHasErrors(['author_name', 'author_role', 'quote']);
    }
}