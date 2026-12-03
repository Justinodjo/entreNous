<?php

namespace Tests\Feature;

use App\Enums\ContactSubject;
use App\Enums\MessageStatus;
use App\Mail\AdminNotification;
use App\Mail\ContactAcknowledgement;
use App\Mail\ContactReply;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MessagingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['entrenous.admin_notification_email' => 'equipe@example.com']);
        Mail::fake();
    }

    public function test_contact_form_notifies_the_team_and_acknowledges_the_visitor(): void
    {
        $this->post(route('contact.store'), array_merge($this->spamFields(), [
            'name' => 'Awa Koné',
            'email' => 'awa@example.com',
            'subject' => ContactSubject::Question->value,
            'message' => 'Pouvez-vous me préciser le déroulé de la soirée ?',
        ]))->assertRedirect();

        $this->assertSame(1, ContactMessage::count());
        Mail::assertSent(AdminNotification::class, fn ($m) => $m->hasTo('equipe@example.com'));
        Mail::assertSent(ContactAcknowledgement::class, fn ($m) => $m->hasTo('awa@example.com'));
    }

    public function test_admin_can_reply_by_email_and_the_message_becomes_handled(): void
    {
        $message = ContactMessage::factory()->create(['email' => 'awa@example.com']);
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.messages.reply', $message), ['reply_body' => 'Bonjour, voici le programme détaillé.'])
            ->assertRedirect()->assertSessionHas('status');

        $message->refresh();
        $this->assertSame(MessageStatus::Handled, $message->status);
        $this->assertSame($admin->id, $message->replied_by);
        $this->assertNotNull($message->replied_at);
        Mail::assertSent(ContactReply::class, fn ($m) => $m->hasTo('awa@example.com'));
    }

    public function test_reply_requires_a_body_and_an_admin(): void
    {
        $message = ContactMessage::factory()->create(['email' => 'awa@example.com']);

        $this->post(route('admin.messages.reply', $message), ['reply_body' => 'Bonjour'])->assertRedirect(route('admin.login'));

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('admin.messages.reply', $message), ['reply_body' => ''])
            ->assertSessionHasErrors('reply_body');

        Mail::assertNothingSent();
    }
}