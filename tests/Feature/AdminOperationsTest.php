<?php

namespace Tests\Feature;

use App\Enums\DinnerStatus;
use App\Enums\MessageStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Enums\TestimonialStatus;
use App\Models\ContactMessage;
use App\Models\Dinner;
use App\Models\Faq;
use App\Models\Partner;
use App\Models\Reservation;
use App\Models\Sector;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminOperationsTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->admin()->create();
    }

    private function dinnerPayload(array $override = []): array
    {
        return array_merge([
            'sector_id' => Sector::factory()->create()->id,
            'partner_id' => Partner::factory()->create()->id,
            'title' => 'Les soignants',
            'title_accent' => 'à table',
            'starts_at' => now()->addMonth()->format('Y-m-d\TH:i'),
            'capacity' => 12,
            'price_fcfa' => 35000,
            'status' => 'draft',
            'audience' => "Médecins\nPharmaciens",
            'program' => "19 h 00 | Accueil et dégustation\n22 h 00 | Engagements",
        ], $override);
    }

    public function test_admin_creates_a_dinner_with_parsed_program_and_slug(): void
    {
        $this->actingAs($this->admin())->post(route('admin.dinners.store'), $this->dinnerPayload())
            ->assertRedirect(route('admin.dinners.index'));

        $dinner = Dinner::firstOrFail();
        $this->assertSame(['Médecins', 'Pharmaciens'], $dinner->audience);
        $this->assertSame([['time' => '19 h 00', 'label' => 'Accueil et dégustation'], ['time' => '22 h 00', 'label' => 'Engagements']], $dinner->program);
        $this->assertStringStartsWith('les-soignants-', $dinner->slug);
        $this->assertSame(DinnerStatus::Draft, $dinner->status);
    }

    public function test_dinner_validation_errors(): void
    {
        $this->actingAs($this->admin())->post(route('admin.dinners.store'), ['title' => ''])
            ->assertSessionHasErrors(['sector_id', 'title', 'starts_at', 'capacity', 'price_fcfa', 'status']);
    }

    public function test_capacity_cannot_go_below_reserved_seats(): void
    {
        $dinner = Dinner::factory()->create();
        Reservation::factory()->count(3)->create(['dinner_id' => $dinner->id]);

        $this->actingAs($this->admin())->put(route('admin.dinners.update', $dinner), $this->dinnerPayload([
            'sector_id' => $dinner->sector_id, 'partner_id' => $dinner->partner_id, 'slug' => $dinner->slug, 'capacity' => 2,
        ]))->assertSessionHasErrors('capacity');

        $this->assertSame(12, $dinner->fresh()->capacity);
    }

    public function test_publish_unpublish_and_archive(): void
    {
        $admin = $this->admin();
        $dinner = Dinner::factory()->draft()->create();

        $this->actingAs($admin)->patch(route('admin.dinners.status', $dinner), ['status' => 'published']);
        $this->assertSame(DinnerStatus::Published, $dinner->fresh()->status);

        $this->actingAs($admin)->patch(route('admin.dinners.status', $dinner), ['status' => 'archived']);
        $this->assertSame(DinnerStatus::Archived, $dinner->fresh()->status);

        $this->actingAs($admin)->patch(route('admin.dinners.status', $dinner), ['status' => 'nimporte'])->assertSessionHasErrors('status');
    }

    public function test_dinner_with_reservations_cannot_be_deleted_but_empty_one_can(): void
    {
        $admin = $this->admin();
        $withBookings = Dinner::factory()->create();
        Reservation::factory()->create(['dinner_id' => $withBookings->id]);
        $empty = Dinner::factory()->create();

        $this->actingAs($admin)->delete(route('admin.dinners.destroy', $withBookings))->assertSessionHasErrors('form');
        $this->actingAs($admin)->delete(route('admin.dinners.destroy', $empty));

        $this->assertModelExists($withBookings);
        $this->assertModelMissing($empty);
    }

    public function test_cover_image_upload_is_validated_and_stored(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.dinners.store'), $this->dinnerPayload(['cover_image' => UploadedFile::fake()->create('virus.php', 10, 'text/x-php')]))
            ->assertSessionHasErrors('cover_image');

        $this->actingAs($admin)->post(route('admin.dinners.store'), $this->dinnerPayload(['cover_image' => UploadedFile::fake()->image('couverture.jpg', 800, 600)]));

        Storage::disk('public')->assertExists(Dinner::firstOrFail()->cover_image);
    }

    public function test_mark_reservation_paid_confirms_it(): void
    {
        $reservation = Reservation::factory()->create();

        $this->actingAs($this->admin())->post(route('admin.reservations.paid', $reservation));

        $reservation->refresh();
        $this->assertSame(PaymentStatus::Paid, $reservation->payment_status);
        $this->assertSame(ReservationStatus::Confirmed, $reservation->status);
        $this->assertNotNull($reservation->confirmed_at);
    }

    public function test_admin_cancellation_frees_the_seat(): void
    {
        $dinner = Dinner::factory()->capacity(1)->create();
        $reservation = Reservation::factory()->create(['dinner_id' => $dinner->id]);
        $this->assertTrue($dinner->isFull());

        $this->actingAs($this->admin())->post(route('admin.reservations.cancel', $reservation));

        $this->assertFalse($dinner->fresh()->isFull());
    }

    public function test_cancelled_reservation_cannot_be_reactivated_when_dinner_is_full(): void
    {
        $dinner = Dinner::factory()->capacity(1)->create();
        $cancelled = Reservation::factory()->cancelled()->create(['dinner_id' => $dinner->id]);
        Reservation::factory()->create(['dinner_id' => $dinner->id]);

        $this->actingAs($this->admin())->put(route('admin.reservations.update', $cancelled), [
            'status' => 'confirmed', 'payment_status' => 'pending',
        ])->assertSessionHasErrors('form');

        $this->assertSame(ReservationStatus::Cancelled, $cancelled->fresh()->status);
    }

    public function test_reservations_can_be_filtered_and_exported(): void
    {
        $a = Reservation::factory()->create(['last_name' => 'Alpha']);
        Reservation::factory()->create(['last_name' => 'Bravo']);
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.reservations.index', ['q' => 'Alpha']))
            ->assertSee($a->reference)->assertDontSee('Bravo');

        $csv = $this->actingAs($admin)->get(route('admin.reservations.export'))->assertOk()->streamedContent();
        $this->assertStringContainsString($a->reference, $csv);
        $this->assertStringContainsString('Référence', $csv);
    }

    public function test_csv_export_neutralises_formulas(): void
    {
        $r = Reservation::factory()->create(['company' => '=HYPERLINK("http://evil")']);

        $csv = $this->actingAs($this->admin())->get(route('admin.reservations.export'))->streamedContent();

        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringNotContainsString(';=HYPERLINK', $csv);
    }

    public function test_partner_crud_with_logo_and_deletion_rule(): void
    {
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.partners.store'), [
            'name' => 'Chez Exemple', 'type' => 'restaurant', 'city' => 'Cotonou', 'is_active' => '1',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 100),
        ])->assertRedirect(route('admin.partners.index'));

        $partner = Partner::firstOrFail();
        Storage::disk('public')->assertExists($partner->logo_path);

        $this->actingAs($admin)->patch(route('admin.partners.toggle', $partner));
        $this->assertFalse($partner->fresh()->is_active);

        Dinner::factory()->create(['partner_id' => $partner->id]);
        $this->actingAs($admin)->delete(route('admin.partners.destroy', $partner))->assertSessionHasErrors('form');
        $this->assertModelExists($partner);
    }

    public function test_partner_logo_rejects_svg(): void
    {
        $this->actingAs($this->admin())->post(route('admin.partners.store'), [
            'name' => 'X', 'type' => 'partner', 'logo' => UploadedFile::fake()->create('logo.svg', 5, 'image/svg+xml'),
        ])->assertSessionHasErrors('logo');
    }

    public function test_testimonial_moderation(): void
    {
        $admin = $this->admin();
        $t = Testimonial::factory()->create();

        $this->actingAs($admin)->patch(route('admin.testimonials.status', $t), ['status' => 'approved']);
        $this->assertSame(TestimonialStatus::Approved, $t->fresh()->status);
        $this->assertNotNull($t->fresh()->published_at);

        $this->actingAs($admin)->patch(route('admin.testimonials.status', $t), ['status' => 'pending']);
        $this->assertNull($t->fresh()->published_at);

        $this->actingAs($admin)->patch(route('admin.testimonials.status', $t), ['status' => 'rejected']);
        $this->assertSame(TestimonialStatus::Rejected, $t->fresh()->status);

        $this->actingAs($admin)->delete(route('admin.testimonials.destroy', $t));
        $this->assertModelMissing($t);
    }

    public function test_message_is_marked_read_when_opened_and_status_can_change(): void
    {
        $admin = $this->admin();
        $m = ContactMessage::factory()->create();

        $this->actingAs($admin)->get(route('admin.messages.show', $m))->assertOk();
        $this->assertSame(MessageStatus::Read, $m->fresh()->status);

        $this->actingAs($admin)->put(route('admin.messages.update', $m), ['status' => 'handled']);
        $this->assertSame(MessageStatus::Handled, $m->fresh()->status);
    }

    public function test_faq_crud_and_ordering_on_public_page(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.faqs.store'), ['question' => 'Seconde ?', 'answer' => 'Réponse B', 'sort_order' => 2, 'is_visible' => '1']);
        $this->actingAs($admin)->post(route('admin.faqs.store'), ['question' => 'Première ?', 'answer' => 'Réponse A', 'sort_order' => 1, 'is_visible' => '1']);
        $this->actingAs($admin)->post(route('admin.faqs.store'), ['question' => 'Cachée ?', 'answer' => 'X', 'sort_order' => 3]);

        $this->get(route('contact.show'))->assertSeeInOrder(['Première ?', 'Seconde ?'])->assertDontSee('Cachée ?');

        $faq = Faq::where('question', 'Cachée ?')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.faqs.destroy', $faq));
        $this->assertModelMissing($faq);
    }

    public function test_admin_creates_user_with_hashed_password(): void
    {
        $this->actingAs($this->admin())->post(route('admin.users.store'), [
            'name' => 'Nouvelle Gestionnaire', 'email' => 'gestion@example.com', 'role' => 'manager', 'is_active' => '1', 'password' => 'MotDePasse2026',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'gestion@example.com')->firstOrFail();
        $this->assertNotSame('MotDePasse2026', $user->password);
        $this->assertTrue(password_verify('MotDePasse2026', $user->password));
    }

    public function test_weak_password_is_rejected(): void
    {
        $this->actingAs($this->admin())->post(route('admin.users.store'), [
            'name' => 'X', 'email' => 'x@example.com', 'role' => 'manager', 'password' => 'court',
        ])->assertSessionHasErrors('password');
    }

    public function test_settings_update_changes_public_rules(): void
    {
        $this->actingAs($this->admin())->put(route('admin.settings.update'), [
            'cancellation_days' => 5, 'service_fee_fcfa' => 2000, 'contact_email' => 'hello@example.com',
        ])->assertSessionHas('status');

        $this->assertSame(5, Setting::int('cancellation_days'));
        $this->get(route('contact.show'))->assertSee('hello@example.com');
    }

    public function test_dashboard_statistics(): void
    {
        Reservation::factory()->confirmed()->create(['total_fcfa' => 35000]);
        ContactMessage::factory()->create();

        $this->actingAs($this->admin())->get(route('admin.dashboard'))
            ->assertOk()->assertSee('35 000')->assertSee('Nouveaux messages');
    }
}
