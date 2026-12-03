<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Enums\TransactionStatus;
use App\Exceptions\ReservationException;
use App\Models\Reservation;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $payments)
    {
    }

    /** Crée la transaction et envoie le client vers la page de paiement hébergée par FedaPay. */
    public function checkout(string $reference, string $token): RedirectResponse
    {
        $reservation = $this->find($reference, $token);

        try {
            $url = $this->payments->startCheckout($reservation);
        } catch (ReservationException $e) {
            return redirect()->route('reservations.show', [$reference, $token])->withErrors(['form' => $e->getMessage()]);
        }

        return redirect()->away($url);
    }

    /**
     * Retour du client après le paiement (callback_url). L'URL n'est jamais crue sur parole :
     * on relit le statut réel de la dernière transaction auprès du prestataire.
     */
    public function return(string $reference, string $token): RedirectResponse
    {
        $reservation = $this->find($reference, $token);
        $back = redirect()->route('reservations.show', [$reference, $token]);

        $payment = $reservation->payments()->whereNotNull('provider_transaction_id')->latest('id')->first();

        if ($payment) {
            try {
                $payment = $this->payments->syncFromProvider($payment->provider_transaction_id) ?? $payment;
            } catch (Throwable $e) {
                report($e); // le webhook finira de synchroniser ; on affiche l'état connu
            }
        }

        $reservation->refresh();

        if ($reservation->payment_status === PaymentStatus::Paid && ! $reservation->isCancelled()) {
            return $back->with('status', 'Paiement reçu : votre réservation est confirmée. Un e-mail de confirmation vous est envoyé.');
        }

        return match ($payment?->status) {
            TransactionStatus::Declined, TransactionStatus::Canceled => $back->withErrors(['form' => 'Le paiement n\'a pas abouti. Vous pouvez réessayer avec « Payer maintenant ».']),
            default => $back->with('status', 'Votre paiement est en cours de vérification. Cette page et votre e-mail se mettront à jour dès sa validation.'),
        };
    }

    private function find(string $reference, string $token): Reservation
    {
        $reservation = Reservation::query()->with('dinner')->where('reference', $reference)->firstOrFail();

        abort_unless(hash_equals($reservation->access_token, $token), 404);

        return $reservation;
    }
}