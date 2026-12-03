<?php

namespace App\Services;

use App\Contracts\PushGateway;
use App\Models\PushSubscription;
use App\Models\Reservation;
use Illuminate\Support\Collection;
use Throwable;

/** Notifications push navigateur : équipe (admin) et clients (liés à leur réservation). Ne lève jamais d'exception. */
class PushService
{
    public function __construct(private readonly PushGateway $gateway)
    {
    }

    public function toTeam(string $title, string $body, string $url, string $tag = 'equipe'): void
    {
        $this->deliver(PushSubscription::query()->where('audience', PushSubscription::ADMIN)->get(), $title, $body, $url, $tag);
    }

    public function toReservation(Reservation $reservation, string $title, string $body, string $tag = 'reservation'): void
    {
        $url = route('reservations.show', [$reservation->reference, $reservation->access_token]);

        $this->deliver(
            PushSubscription::query()->where('audience', PushSubscription::CLIENT)->where('reservation_id', $reservation->id)->get(),
            $title,
            $body,
            $url,
            $tag.'-'.$reservation->reference,
        );
    }

    /** @param  Collection<int, PushSubscription>  $subscriptions */
    private function deliver(Collection $subscriptions, string $title, string $body, string $url, string $tag): void
    {
        if ($subscriptions->isEmpty()) {
            return;
        }

        try {
            $expired = $this->gateway->send($subscriptions, [
                'title' => $title,
                'body' => $body,
                'url' => $url,
                'tag' => $tag,
                'icon' => asset('assets/img/logo-pied.png'),
            ]);

            if ($expired !== []) {
                PushSubscription::query()->whereIn('endpoint_hash', array_map(fn ($e) => hash('sha256', $e), $expired))->delete();
            }
        } catch (Throwable $e) {
            report($e);
        }
    }
}