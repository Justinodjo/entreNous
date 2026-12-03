<?php

namespace Tests\Support;

use App\Contracts\PushGateway;
use Illuminate\Support\Collection;

/** Passerelle push simulée : enregistre les envois, aucun appel réseau. */
class FakePushGateway implements PushGateway
{
    /** @var list<array{endpoints: list<string>, payload: array<string, mixed>}> */
    public array $sent = [];

    /** @var list<string> endpoints à déclarer expirés */
    public array $expired = [];

    public function send(Collection $subscriptions, array $payload): array
    {
        $endpoints = $subscriptions->pluck('endpoint')->all();
        $this->sent[] = ['endpoints' => $endpoints, 'payload' => $payload];

        return array_values(array_intersect($this->expired, $endpoints));
    }
}