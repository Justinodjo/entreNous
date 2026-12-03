<?php

namespace App\Contracts;

use Illuminate\Support\Collection;

interface PushGateway
{
    /**
     * Envoie une notification à des abonnements.
     *
     * @param  Collection<int, \App\Models\PushSubscription>  $subscriptions
     * @param  array<string, mixed>  $payload
     * @return list<string>  endpoints expirés ou invalides à supprimer
     */
    public function send(Collection $subscriptions, array $payload): array;
}