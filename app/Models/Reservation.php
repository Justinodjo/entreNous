<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use Database\Factories\ReservationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservation extends Model
{
    /** @use HasFactory<ReservationFactory> */
    use HasFactory;

    protected $fillable = [
        'reference', 'dinner_id', 'first_name', 'last_name', 'job_title', 'company', 'phone', 'email',
        'challenge', 'dietary_notes', 'payment_method', 'payment_status', 'status',
        'price_fcfa', 'service_fee_fcfa', 'total_fcfa', 'access_token',
        'confidentiality_accepted_at', 'contact_consent', 'reminder_sent_at', 'pass_code', 'checked_in_at', 'confirmed_at', 'cancelled_at', 'admin_notes',
    ];

    protected $hidden = ['access_token'];

    protected function casts(): array
    {
        return [
            'payment_method' => PaymentMethod::class,
            'payment_status' => PaymentStatus::class,
            'status' => ReservationStatus::class,
            'confidentiality_accepted_at' => 'datetime',
            'contact_consent' => 'boolean',
            'reminder_sent_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'confirmed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function dinner(): BelongsTo
    {
        return $this->belongsTo(Dinner::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', array_map(fn ($s) => $s->value, ReservationStatus::active()));
    }

    public function fullName(): string
    {
        return trim($this->first_name.' '.$this->last_name);
    }

    /** Pass d'entrée valable : réservation confirmée ET payée (ni annulée, ni en attente de paiement). */
    public function hasValidPass(): bool
    {
        return $this->status === ReservationStatus::Confirmed && $this->payment_status === PaymentStatus::Paid;
    }

    /** Code secret du QR code, créé à la première demande. L'UPDATE conditionnel évite deux codes différents en cas de requêtes simultanées. */
    public function ensurePassCode(): string
    {
        if ($this->pass_code) {
            return $this->pass_code;
        }

        do {
            $code = Str::random(32);
        } while (static::query()->where('pass_code', $code)->exists());

        static::query()->whereKey($this->id)->whereNull('pass_code')->update(['pass_code' => $code]);

        return (string) $this->refresh()->pass_code;
    }

    /** Adresse encodée dans le QR code : fiche d'entrée de l'administration (connexion exigée). */
    public function checkInUrl(): string
    {
        return route('admin.checkin.show', $this->ensurePassCode());
    }

    public function isCancelled(): bool
    {
        return $this->status === ReservationStatus::Cancelled;
    }
}