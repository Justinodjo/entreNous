<?php

namespace App\Services;

use App\Contracts\PushGateway;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

/** Web Push (protocole standard, clés VAPID) via la bibliothèque minishlink/web-push. */
class MinishlinkPushGateway implements PushGateway
{
    public function send(Collection $subscriptions, array $payload): array
    {
        $public = config('services.webpush.public_key');
        $private = config('services.webpush.private_key');

        if (! $public || ! $private || $subscriptions->isEmpty()) {
            return [];
        }

        $webPush = new WebPush(['VAPID' => [
            'subject' => config('services.webpush.subject') ?: config('app.url'),
            'publicKey' => $public,
            'privateKey' => $private,
        ]]);

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        foreach ($subscriptions as $subscription) {
            $webPush->queueNotification(Subscription::create([
                'endpoint' => $subscription->endpoint,
                'publicKey' => $subscription->public_key,
                'authToken' => $subscription->auth_token,
                'contentEncoding' => $subscription->content_encoding ?: 'aes128gcm',
            ]), $json);
        }

        $expired = [];

        foreach ($webPush->flush() as $report) {
            if ($report->isSuccess()) {
                continue;
            }

            if ($report->isSubscriptionExpired()) {
                $expired[] = $report->getEndpoint();
            } else {
                Log::warning('Échec d\'envoi push : '.$report->getReason());
            }
        }

        return $expired;
    }
}