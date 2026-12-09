<?php

namespace Tests\Feature;

use App\Models\Dinner;
use App\Models\Partner;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Retours client : bandeau « Ils nous accueillent » avec logos, photo de l'hôte sur la page du dîner, réseaux sociaux. */
class PartnerPhotoTest extends TestCase
{
    use RefreshDatabase;

    public function test_partners_strip_says_they_welcome_us_and_shows_logos(): void
    {
        Storage::fake('public');
        $partner = Partner::factory()->create(['name' => 'Golden Tulip', 'is_active' => true, 'logo_path' => 'partners/golden-tulip.png']);

        $this->get(route('partners.index'))
            ->assertOk()
            ->assertSee('Ils nous accueillent')
            ->assertDontSee('nous accompagnent')
            ->assertSee($partner->logoUrl(), false);
    }

    public function test_admin_can_upload_a_logo_and_a_separate_photo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $partner = Partner::factory()->create();

        $this->actingAs($admin)->put(route('admin.partners.update', $partner), [
            'name' => $partner->name, 'type' => $partner->type->value, 'is_active' => '1',
            'logo' => UploadedFile::fake()->image('logo.png', 300, 120),
            'photo' => UploadedFile::fake()->image('salle.jpg', 1200, 800),
        ])->assertSessionHasNoErrors();

        $partner->refresh();
        $this->assertNotNull($partner->logo_path);
        $this->assertNotNull($partner->photo_path);
        $this->assertNotSame($partner->logo_path, $partner->photo_path);
        Storage::disk('public')->assertExists([$partner->logo_path, $partner->photo_path]);
    }

    public function test_dinner_page_shows_the_photo_then_falls_back_to_the_logo(): void
    {
        Storage::fake('public');
        $partner = Partner::factory()->create(['logo_path' => 'partners/logo.png', 'photo_path' => 'partners/salle.jpg']);
        $dinner = Dinner::factory()->create(['partner_id' => $partner->id]);

        $this->get(route('dinners.show', $dinner))->assertSee('host__photo--cover', false)->assertSee($partner->photoUrl(), false);

        $partner->update(['photo_path' => null]);
        $this->get(route('dinners.show', $dinner))->assertDontSee('host__photo--cover', false)->assertSee('host__photo--logo', false);
    }

    public function test_compact_footer_shows_social_icons_when_links_are_set(): void
    {
        $this->get(route('contact.show'))->assertDontSee('footer__icons', false);

        Setting::put('social_instagram', 'https://instagram.com/entrenous');
        Setting::put('social_facebook', 'https://facebook.com/entrenous');

        $this->get(route('contact.show'))
            ->assertSee('aria-label="Instagram"', false)
            ->assertSee('aria-label="Facebook"', false);
    }
}