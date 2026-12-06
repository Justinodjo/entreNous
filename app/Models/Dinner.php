<?php

namespace App\Models;

use App\Enums\DinnerStatus;
use App\Enums\ReservationStatus;
use Database\Factories\DinnerFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Dinner extends Model
{
    /** @use HasFactory<DinnerFactory> */
    use HasFactory;

    protected $fillable = [
        'sector_id', 'partner_id', 'title', 'title_accent', 'slug', 'headline', 'intro',
        'chef_name', 'starts_at', 'capacity', 'price_fcfa', 'early_bird_price_fcfa', 'early_bird_until', 'status', 'audience', 'program',
        'recap', 'attendees_count', 'cover_image',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'status' => DinnerStatus::class,
            'audience' => 'array',
            'program' => 'array',
            'capacity' => 'integer',
            'price_fcfa' => 'integer',
            'early_bird_price_fcfa' => 'integer',
            'early_bird_until' => 'date',
            'attendees_count' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /* ---------------------------------------------------------------- Portées */

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', DinnerStatus::Published->value);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->where('starts_at', '>=', now());
    }

    public function scopePast(Builder $query): Builder
    {
        return $query->where('starts_at', '<', now());
    }

    /** Ajoute l'attribut « seats_taken » (places occupées) à chaque dîner. */
    public function scopeWithSeatsTaken(Builder $query): Builder
    {
        return $query->withCount(['reservations as seats_taken' => function (Builder $q) {
            $q->whereIn('status', array_map(fn ($s) => $s->value, ReservationStatus::active()));
        }]);
    }

    /* ----------------------------------------------------------- Disponibilités */

    public function seatsTaken(): int
    {
        if (array_key_exists('seats_taken', $this->attributes)) {
            return (int) $this->attributes['seats_taken'];
        }

        return $this->reservations()
            ->whereIn('status', array_map(fn ($s) => $s->value, ReservationStatus::active()))
            ->count();
    }

    public function seatsLeft(): int
    {
        return max(0, $this->capacity - $this->seatsTaken());
    }

    public function isFull(): bool
    {
        return $this->seatsLeft() === 0;
    }

    public function isUpcoming(): bool
    {
        return $this->starts_at !== null && $this->starts_at->isFuture();
    }

    /** Un dîner est réservable s'il est publié, à venir et qu'il reste des places. */
    public function isBookable(): bool
    {
        return $this->status === DinnerStatus::Published && $this->isUpcoming() && ! $this->isFull();
    }

    /* ------------------------------------------------------------ Présentation */

    /** Ex. « Jeudi 12 mars 2027 · 19 h 30 » (maquette : [Jour, date] · [19 h 30]). */
    public function formattedDateTime(): string
    {
        if (! $this->starts_at) {
            return 'Date à confirmer';
        }

        $date = $this->starts_at->copy()->locale('fr')->translatedFormat('l j F Y');

        return ucfirst($date).' · '.$this->starts_at->format('G \h i');
    }

    public function formattedShortDate(): string
    {
        return $this->starts_at
            ? $this->starts_at->copy()->locale('fr')->translatedFormat('j F Y')
            : 'Date à confirmer';
    }

    /** Prix normal (hors early bird). */
    public function formattedPrice(): string
    {
        return number_format($this->price_fcfa, 0, ',', ' ');
    }

    /** Le tarif early bird est valable jusqu'à la fin de la journée indiquée (heure du Bénin, UTC+1). */
    public function earlyBirdActive(): bool
    {
        if ($this->early_bird_price_fcfa === null || $this->early_bird_until === null) {
            return false;
        }

        $deadline = \Illuminate\Support\Carbon::parse($this->early_bird_until->toDateString(), 'Africa/Porto-Novo')->endOfDay();

        return now()->lte($deadline);
    }

    /** Prix à payer aujourd'hui : early bird tant qu'il est valable, prix normal ensuite. */
    public function currentPrice(): int
    {
        return $this->earlyBirdActive() ? (int) $this->early_bird_price_fcfa : (int) $this->price_fcfa;
    }

    public function formattedCurrentPrice(): string
    {
        return number_format($this->currentPrice(), 0, ',', ' ');
    }

    public function earlyBirdNote(): ?string
    {
        if (! $this->earlyBirdActive()) {
            return null;
        }

        return 'Tarif early bird jusqu\'au '.$this->early_bird_until->copy()->locale('fr')->translatedFormat('j F').' · puis '.$this->formattedPrice().' FCFA';
    }

    public function venueLine(): string
    {
        if (! $this->partner) {
            return 'Lieu à confirmer';
        }

        return trim($this->partner->name.($this->partner->city ? ', '.$this->partner->city : ''));
    }

    public function coverUrl(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }

        // Les visuels d'origine de la maquette sont servis depuis public/assets.
        if (str_starts_with($this->cover_image, 'assets/')) {
            return asset($this->cover_image);
        }

        return Storage::disk('public')->url($this->cover_image);
    }

    public function attendeesLabelCount(): int
    {
        return $this->attendees_count ?? $this->seatsTaken();
    }
}