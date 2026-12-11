<?php

namespace App\Services;

use App\Contracts\PaymentGateway;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Enums\TransactionStatus;
use App\Exceptions\ReservationException;
use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Paiement en ligne des réservations.
 *
 * Règle d'or : le statut d'un paiement n'est JAMAIS déduit de l'URL de retour ni du contenu d'un webhook.
 * On interroge toujours l'API du prestataire (retrieve) avant de confirmer une réservation.
 */
class PaymentService
{
    /** Montant minimal accepté par le prestataire (FCFA). */
    private const MIN_AMOUNT = 100;

    public function __construct(
        private readonly PaymentGateway $gateway,
        private readonly ReservationService $reservations,
        private readonly NotificationService $notifications,
    ) {
    }

    /**
     * Crée une transaction et renvoie l'URL de la page de paiement.
     *
     * @throws ReservationException
     */
    public function startCheckout(Reservation $reservation): string
    {
        if ($reservation->isCancelled()) {
            throw new ReservationException('Cette réservation est annulée : elle ne peut plus être payée.');
        }

        if ($reservation->payment_status === PaymentStatus::Paid) {
            throw new ReservationException('Cette réservation est déjà payée.');
        }

        if ($reservation->total_fcfa < self::MIN_AMOUNT) {
            throw new ReservationException('Le montant de cette réservation ne permet pas un paiement en ligne. Contactez-nous.');
        }

        $payment = $reservation->payments()->create([
            'provider' => 'fedapay',
            'environment' => $this->gateway->environment(),
            'status' => TransactionStatus::Pending,
            'amount_fcfa' => $reservation->total_fcfa,
        ]);

        try {
            $checkout = $this->gateway->createCheckout(
                $reservation,
                route('payments.return', [$reservation->reference, $reservation->access_token]),
            );
        } catch (Throwable $e) {
            report($e);
            $payment->update(['status' => TransactionStatus::Failed]);

            throw new ReservationException('Le service de paiement est momentanément indisponible. Réessayez dans quelques minutes.');
        }

        $payment->update(['provider_transaction_id' => $checkout['id']]);

        return $checkout['url'];
    }

    /**
     * Synchronise un paiement avec l'état réel chez le prestataire (appelé par le retour client ET par le webhook).
     * Idempotent : peut être appelé plusieurs fois sans effet de bord.
     */
    public function syncFromProvider(string $transactionId): ?Payment
    {
        // Seuls les paiements créés dans l'environnement actuel sont concernés : un numéro de transaction sandbox ne doit jamais être relu en live.
        $payment = Payment::query()
            ->where('environment', $this->gateway->environment())
            ->where('provider_transaction_id', $transactionId)
            ->first();

        if (! $payment) {
            return null;
        }

        $remote = $this->gateway->retrieve($transactionId);

        return $this->apply($payment, $remote['status'], $remote['amount']);
    }

    private function apply(Payment $payment, string $remoteStatus, int $remoteAmount): Payment
    {
        $after = null; // e-mails à envoyer une fois la transaction SQL validée

        $payment = DB::transaction(function () use ($payment, $remoteStatus, $remoteAmount, &$after) {
            $payment = Payment::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();

            // Déjà traité (webhook rejoué, double retour client) : rien à refaire.
            if (in_array($payment->status, [TransactionStatus::Approved, TransactionStatus::Review], true)) {
                return $payment;
            }

            if ($remoteStatus !== 'approved') {
                $mapped = match ($remoteStatus) {
                    'declined' => TransactionStatus::Declined,
                    'canceled', 'cancelled' => TransactionStatus::Canceled,
                    default => null, // pending, transferred… : on attend le prochain événement
                };

                if ($mapped) {
                    $payment->update(['status' => $mapped]);
                }

                return $payment;
            }

            /** @var Reservation $reservation */
            $reservation = Reservation::query()->with('dinner')->whereKey($payment->reservation_id)->lockForUpdate()->firstOrFail();

            if ($remoteAmount !== $reservation->total_fcfa) {
                $payment->update(['status' => TransactionStatus::Review]);
                $after = fn () => $this->notifications->paymentNeedsReview($reservation, $remoteAmount);

                return $payment;
            }

            $payment->update(['status' => TransactionStatus::Approved, 'paid_at' => now()]);

            if ($reservation->isCancelled()) {
                // Le client a payé après annulation : l'argent est reçu mais la place n'est plus à lui.
                $reservation->update(['payment_status' => PaymentStatus::Paid]);
                $after = fn () => $this->notifications->paymentOnCancelledReservation($reservation);

                return $payment;
            }

            $this->reservations->markPaid($reservation);
            $after = fn () => $this->notifications->paymentConfirmed($reservation->refresh());

            return $payment;
        });

        if ($after) {
            $after();
        }

        return $payment;
    }

    /**
     * Annule les réservations jamais payées au-delà du délai « payment_hold_hours » afin de libérer les places.
     *
     * @return int nombre de réservations annulées
     */
    public function expireUnpaid(int $hours): int
    {
        if ($hours <= 0) {
            return 0;
        }

        $count = 0;

        Reservation::query()
            ->where('status', ReservationStatus::Pending->value)
            ->where('payment_status', PaymentStatus::Pending->value)
            ->where('created_at', '<', now()->subHours($hours))
            ->whereDoesntHave('payments', fn ($q) => $q->whereIn('status', [TransactionStatus::Approved->value, TransactionStatus::Review->value]))
            ->with('dinner')
            ->get()
            ->each(function (Reservation $reservation) use (&$count) {
                $this->reservations->cancel($reservation, byGuest: false);
                $this->notifications->reservationCancelled($reservation->refresh());
                $count++;
            });

        return $count;
    }
}