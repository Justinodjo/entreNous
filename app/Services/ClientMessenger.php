<?php

namespace App\Services;

use App\Contracts\SmsGateway;
use App\Contracts\WhatsAppGateway;
use App\Models\OutboundMessage;
use App\Models\Reservation;
use App\Support\PhoneNumber;
use Illuminate\Support\Str;
use Throwable;

/**
 * Messages SMS + WhatsApp aux clients (confirmation de paiement, rappel, annulation).
 * Envoyés uniquement si le client a donné son consentement et si MESSAGING_ENABLED=true.
 * Ne lève jamais d'exception : un échec est journalisé (table outbound_messages) et n'affecte ni paiement ni réservation.
 */
class ClientMessenger
{
    public function __construct(
        private readonly WhatsAppGateway $whatsapp,
        private readonly SmsGateway $sms,
    ) {
    }

    public function paymentConfirmed(Reservation $reservation): void
    {
        $reservation->loadMissing('dinner');

        $this->dispatch($reservation, 'payment_confirmed', $this->details($reservation),
            'Entre nous : paiement recu, votre place est confirmee. '.$this->dinnerLine($reservation)
            .' Ref '.$reservation->reference.'. '.$this->url($reservation));
    }

    public function reminder(Reservation $reservation): void
    {
        $reservation->loadMissing('dinner');

        $this->dispatch($reservation, 'reminder', $this->details($reservation),
            'Entre nous : rappel, votre diner a lieu bientot. '.$this->dinnerLine($reservation)
            .' Ref '.$reservation->reference.'. '.$this->url($reservation));
    }

    public function cancelled(Reservation $reservation): void
    {
        $reservation->loadMissing('dinner');

        $this->dispatch($reservation, 'cancelled', [$reservation->first_name, $reservation->reference, $this->dinnerTitle($reservation)],
            'Entre nous : votre reservation '.$reservation->reference.' ('.$this->dinnerTitle($reservation).') a ete annulee.');
    }

    /**
     * @param  list<string>  $whatsappParams  valeurs de {{1}}, {{2}}… du modèle WhatsApp
     */
    private function dispatch(Reservation $reservation, string $kind, array $whatsappParams, string $smsText): void
    {
        if (! config('services.messaging.enabled') || ! $reservation->contact_consent) {
            return;
        }

        $to = PhoneNumber::toE164($reservation->phone);

        if ($to === null) {
            return;
        }

        $template = (string) config('services.whatsapp.templates.'.$kind);

        $whatsappSent = $this->whatsapp->isConfigured()
            && $this->attempt($reservation, 'whatsapp', $kind, fn () => $this->whatsapp->sendTemplate($to, $template, $whatsappParams));

        if (config('services.messaging.strategy') === 'both' || ! $whatsappSent) {
            if ($this->sms->isConfigured()) {
                // ASCII : évite le passage en UCS-2 (70 caractères/SMS au lieu de 160).
                $this->attempt($reservation, 'sms', $kind, fn () => $this->sms->send($to, Str::ascii($smsText)));
            }
        }
    }

    private function attempt(Reservation $reservation, string $channel, string $kind, callable $send): bool
    {
        try {
            $send();
            $status = 'sent';
            $error = null;
        } catch (Throwable $e) {
            report($e);
            $status = 'failed';
            $error = mb_substr($e->getMessage(), 0, 500);
        }

        OutboundMessage::query()->create([
            'reservation_id' => $reservation->id,
            'channel' => $channel,
            'kind' => $kind,
            'status' => $status,
            'error' => $error,
        ]);

        return $status === 'sent';
    }

    /** Paramètres des modèles « confirmation » et « rappel » : prénom, dîner, date, lieu, référence. */
    private function details(Reservation $reservation): array
    {
        return [
            $reservation->first_name,
            $this->dinnerTitle($reservation),
            $reservation->dinner->formattedDateTime(),
            $reservation->dinner->venueLine(),
            $reservation->reference,
        ];
    }

    private function dinnerTitle(Reservation $reservation): string
    {
        return trim($reservation->dinner->title.' '.$reservation->dinner->title_accent);
    }

    private function dinnerLine(Reservation $reservation): string
    {
        return $this->dinnerTitle($reservation).', '.$reservation->dinner->formattedDateTime().'.';
    }

    private function url(Reservation $reservation): string
    {
        return route('reservations.show', [$reservation->reference, $reservation->access_token]);
    }
}