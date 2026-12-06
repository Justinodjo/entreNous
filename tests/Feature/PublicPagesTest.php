<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\Dinner;
use App\Models\Faq;
use App\Models\Partner;
use App\Models\Reservation;
use App\Models\Sector;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_respond_ok(): void
    {
        $dinner = Dinner::factory()->create();

        foreach ([
            route('home'), route('dinners.index'), route('dinners.show', $dinner), route('reservations.create'),
            route('partners.index'),
            route('contact.show'), route('legal.notice'), route('legal.privacy'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_home_shows_next_dinner_and_original_texts(): void
    {
        Dinner::factory()->create(['title' => 'Les soignants', 'price_fcfa' => 35000]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Réunir à la')
            ->assertSee('Les soignants')
            ->assertSee('35 000')
            ->assertSee('Une édition par métier');
    }

    public function test_home_without_dinner_still_renders(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Bientôt à');
    }

    public function test_dinner_list_only_shows_published_upcoming_dinners(): void
    {
        Dinner::factory()->create(['title' => 'Les visibles']);
        Dinner::factory()->draft()->create(['title' => 'Les brouillons']);
        Dinner::factory()->archived()->create(['title' => 'Les archivés']);
        Dinner::factory()->past()->create(['title' => 'Les passés']);

        $this->get(route('dinners.index'))
            ->assertSee('Les visibles')
            ->assertDontSee('Les brouillons')
            ->assertDontSee('Les archivés')
            ->assertDontSee('Les passés');
    }

    public function test_dinner_list_filters_by_sector(): void
    {
        $a = Sector::factory()->create(['name' => 'Secteur A', 'slug' => 'a']);
        $b = Sector::factory()->create(['name' => 'Secteur B', 'slug' => 'b']);
        Dinner::factory()->create(['sector_id' => $a->id, 'title' => 'Table alpha']);
        Dinner::factory()->create(['sector_id' => $b->id, 'title' => 'Table beta']);

        $this->get(route('dinners.index', ['secteur' => 'a']))
            ->assertSee('Table alpha')
            ->assertDontSee('Table beta');
    }

    public function test_full_dinner_is_flagged_complet_with_waiting_list(): void
    {
        $dinner = Dinner::factory()->capacity(1)->create(['title' => 'Table pleine']);
        Reservation::factory()->create(['dinner_id' => $dinner->id]);

        $this->get(route('dinners.index'))->assertSee('Complet')->assertSee("Liste d'attente");
        $this->get(route('reservations.create', ['dinner' => $dinner->slug]))
            ->assertRedirect(route('contact.show', ['subject' => 'waiting_list', 'dinner' => $dinner->slug]));
    }

    public function test_draft_dinner_detail_is_not_found(): void
    {
        $this->get(route('dinners.show', Dinner::factory()->draft()->create()))->assertNotFound();
    }

    public function test_dinner_detail_shows_remaining_seats(): void
    {
        $dinner = Dinner::factory()->capacity(5)->create();
        Reservation::factory()->count(2)->create(['dinner_id' => $dinner->id]);

        $this->get(route('dinners.show', $dinner))->assertSee('Plus que 3 places');
    }

    public function test_testimonials_page_only_shows_approved_ones(): void
    {
        Setting::put('testimonials_enabled', '1');
        Testimonial::factory()->approved()->create(['quote' => 'Citation publiée visible par tous les visiteurs.']);
        Testimonial::factory()->create(['quote' => 'Citation en attente de modération.']);

        $this->get(route('testimonials.index'))
            ->assertSee('Citation publiée visible')
            ->assertDontSee('Citation en attente');
    }

    public function test_partners_page_lists_active_partners_only(): void
    {
        Partner::factory()->create(['name' => 'Actif SA']);
        Partner::factory()->create(['name' => 'Inactif SA', 'is_active' => false]);

        $this->get(route('partners.index'))->assertSee('Actif SA')->assertDontSee('Inactif SA');
    }

    public function test_contact_page_shows_visible_faqs_and_prefills_subject(): void
    {
        Faq::factory()->create(['question' => 'Question visible ?']);
        Faq::factory()->create(['question' => 'Question cachée ?', 'is_visible' => false]);

        $this->get(route('contact.show', ['subject' => 'waiting_list']))
            ->assertSee('Question visible ?')
            ->assertDontSee('Question cachée ?')
            ->assertSee('value="waiting_list" selected', false);
    }
}