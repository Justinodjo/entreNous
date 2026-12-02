<?php

namespace Tests\Unit;

use App\Models\Dinner;
use App\Models\Reservation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DinnerAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_seats_left_ignores_cancelled_reservations(): void
    {
        $dinner = Dinner::factory()->capacity(3)->create();
        Reservation::factory()->count(2)->create(['dinner_id' => $dinner->id]);
        Reservation::factory()->cancelled()->create(['dinner_id' => $dinner->id]);

        $this->assertSame(2, $dinner->seatsTaken());
        $this->assertSame(1, $dinner->seatsLeft());
        $this->assertFalse($dinner->isFull());
    }

    public function test_dinner_is_full_when_capacity_reached(): void
    {
        $dinner = Dinner::factory()->capacity(1)->create();
        Reservation::factory()->create(['dinner_id' => $dinner->id]);

        $this->assertTrue($dinner->isFull());
        $this->assertFalse($dinner->isBookable());
    }

    public function test_draft_or_past_dinner_is_not_bookable(): void
    {
        $this->assertFalse(Dinner::factory()->draft()->create()->isBookable());
        $this->assertFalse(Dinner::factory()->past()->create()->isBookable());
        $this->assertTrue(Dinner::factory()->create()->isBookable());
    }

    public function test_with_seats_taken_scope_counts_active_reservations(): void
    {
        $dinner = Dinner::factory()->create();
        Reservation::factory()->count(2)->create(['dinner_id' => $dinner->id]);
        Reservation::factory()->cancelled()->create(['dinner_id' => $dinner->id]);

        $loaded = Dinner::withSeatsTaken()->findOrFail($dinner->id);

        $this->assertSame(2, $loaded->seatsTaken());
    }

    public function test_formatting_helpers(): void
    {
        $dinner = Dinner::factory()->create(['price_fcfa' => 35000, 'starts_at' => '2027-03-11 19:30:00']);

        $this->assertSame('35 000', $dinner->formattedPrice());
        $this->assertStringContainsString('19 h 30', $dinner->formattedDateTime());
        $this->assertStringContainsString('11 mars 2027', $dinner->formattedDateTime());
    }

    public function test_model_relations(): void
    {
        $dinner = Dinner::factory()->create();
        $reservation = Reservation::factory()->create(['dinner_id' => $dinner->id]);

        $this->assertTrue($dinner->sector->is($dinner->sector));
        $this->assertTrue($dinner->partner->dinners->contains($dinner));
        $this->assertTrue($dinner->reservations->contains($reservation));
        $this->assertTrue($reservation->dinner->is($dinner));
    }
}
