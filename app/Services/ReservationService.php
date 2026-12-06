<?php

namespace App\Services;

use App\Enums\DinnerStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Exceptions\ReservationException;
use App\Models\Dinner;
use App\Models\Reservation;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Logique métier des réservations.
 *
 * Toutes les opérations qui modifient l'occupation d'une table s'exécutent dans une transaction SQL
 * avec un verrou pessimiste (SELECT ... FOR UPDATE) sur la ligne du dîner : deux réservations
 * simultanées ne peuvent donc pas dépasser la capacité.
 */
class ReservationService
{
    /**
     * Enregistre une réservation pour un dîner.
     *
     * @param  array<string, mixed>  $data  Données validées (voir StoreReservationRequest)
     *
     * @throws ReservationException
     */
    public function create(int $dinnerId, array $data): Reservation
    {
        return DB::transaction(function () use ($dinnerId, $data) {
            /** @var Dinner $dinner */
            $dinner = Dinner::query()->whereKey($dinnerId)->lockForUpdate()->firstOrFail();

            if ($dinner->status !== DinnerStatus::Published || ! $dinner->isUpcoming()) {
                throw ReservationException::notBookable();
            }

            if ($dinner->reservations()->active()->count() >= $dinner->capacity) {
                throw ReservationException::full();
            }

            $email = mb_strtolower(trim($data['email']));

            if ($dinner->reservations()->active()->where('email', $email)->exists()) {
                throw ReservationException::duplicate();
            }

            $fee = Setting::int('service_fee_fcfa');

            $reservation = $dinner->reservations()->create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'job_title' => $data['job_title'],
                'company' => $data['company'],
                'phone' => $data['phone'],
                'email' => $email,
                'challenge' => $data['challenge'],
                'dietary_notes' => $data['dietary_notes'] ?? null,
                'payment_method' => $data['payment_method'],
                'payment_status' => PaymentStatus::Pending,
                'status' => ReservationStatus::Pending,
                'price_fcfa' => $dinner->currentPrice(),
                'service_fee_fcfa' => $fee,
                'total_fcfa' => $dinner->currentPrice() + $fee,
                'access_token' => Str::random(40),
                'confidentiality_accepted_at' => now(),
                'contact_consent' => (bool) ($data['contact_consent'] ?? false),
            ]);

            // Référence unique lisible, dérivée de la clé primaire : EN-0001, EN-0002, ...
            $reservation->update(['reference' => sprintf('EN-%04d', $reservation->id)]);

            return $reservation;
        });
    }

    /** Un convive peut annuler en ligne jusqu'à N jours avant le dîner (paramètre « cancellation_days »). */
    public function guestCanCancel(Reservation $reservation): bool
    {
        if ($reservation->isCancelled()) {
            return false;
        }

        $start = $reservation->dinner->starts_at;

        if (! $start) {
            return false;
        }

        return now()->lessThanOrEqualTo($start->copy()->subDays(Setting::int('cancellation_days')));
    }

    /**
     * Annule une réservation.
     *
     * @throws ReservationException si le convive tente d'annuler après le délai autorisé
     */
    public function cancel(Reservation $reservation, bool $byGuest): Reservation
    {
        return DB::transaction(function () use ($reservation, $byGuest) {
            $reservation = Reservation::query()->whereKey($reservation->id)->lockForUpdate()->firstOrFail();

            if ($reservation->isCancelled()) {
                return $reservation;
            }

            if ($byGuest && ! $this->guestCanCancel($reservation)) {
                throw ReservationException::cancellationClosed(Setting::int('cancellation_days'));
            }

            // Le remboursement éventuel est traité manuellement : le paiement n'est pas modifié ici.
            $reservation->update([
                'status' => ReservationStatus::Cancelled,
                'cancelled_at' => now(),
            ]);

            return $reservation;
        });
    }

    /** Marque le paiement comme reçu et confirme la réservation. */
    public function markPaid(Reservation $reservation): Reservation
    {
        if ($reservation->isCancelled()) {
            throw new ReservationException('Une réservation annulée ne peut pas être marquée comme payée.');
        }

        $reservation->update([
            'payment_status' => PaymentStatus::Paid,
            'status' => ReservationStatus::Confirmed,
            'confirmed_at' => $reservation->confirmed_at ?? now(),
        ]);

        return $reservation;
    }

    /** Applique un changement de statut décidé par l'équipe (en re-vérifiant la capacité en cas de réactivation). */
    public function changeStatus(Reservation $reservation, ReservationStatus $new): Reservation
    {
        if ($new === ReservationStatus::Cancelled) {
            return $this->cancel($reservation, byGuest: false);
        }

        return DB::transaction(function () use ($reservation, $new) {
            $dinner = Dinner::query()->whereKey($reservation->dinner_id)->lockForUpdate()->firstOrFail();
            $reservation = Reservation::query()->whereKey($reservation->id)->lockForUpdate()->firstOrFail();

            if ($reservation->isCancelled()) {
                // Réactivation : une place doit être disponible et l'adresse ne doit pas être déjà inscrite.
                if ($dinner->reservations()->active()->count() >= $dinner->capacity) {
                    throw ReservationException::full();
                }

                if ($dinner->reservations()->active()->where('email', $reservation->email)->exists()) {
                    throw ReservationException::duplicate();
                }
            }

            $reservation->update([
                'status' => $new,
                'cancelled_at' => null,
                'confirmed_at' => $new === ReservationStatus::Confirmed
                    ? ($reservation->confirmed_at ?? now())
                    : $reservation->confirmed_at,
            ]);

            return $reservation;
        });
    }

    public function markRefunded(Reservation $reservation): Reservation
    {
        $reservation->update(['payment_status' => PaymentStatus::Refunded]);

        return $reservation;
    }
}