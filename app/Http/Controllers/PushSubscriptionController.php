<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Enregistre l'abonnement push d'un navigateur (objet PushSubscription.toJSON() envoyé par push.js). */
class PushSubscriptionController extends Controller
{
    public function storeAdmin(Request $request): JsonResponse
    {
        $this->save($request, ['audience' => PushSubscription::ADMIN, 'user_id' => $request->user()->id, 'reservation_id' => null]);

        return response()->json(['ok' => true]);
    }

    public function storeClient(Request $request, string $reference, string $token): JsonResponse
    {
        $reservation = Reservation::query()->where('reference', $reference)->firstOrFail();

        abort_unless(hash_equals($reservation->access_token, $token), 404);

        $this->save($request, ['audience' => PushSubscription::CLIENT, 'user_id' => null, 'reservation_id' => $reservation->id]);

        return response()->json(['ok' => true]);
    }

    /** @param  array<string, mixed>  $owner */
    private function save(Request $request, array $owner): void
    {
        $data = $request->validate([
            'endpoint' => ['required', 'url:https', 'max:2000'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
            'contentEncoding' => ['nullable', 'string', 'in:aes128gcm,aesgcm'],
        ]);

        PushSubscription::query()->updateOrCreate(
            ['endpoint_hash' => hash('sha256', $data['endpoint'])],
            $owner + [
                'endpoint' => $data['endpoint'],
                'public_key' => $data['keys']['p256dh'],
                'auth_token' => $data['keys']['auth'],
                'content_encoding' => $data['contentEncoding'] ?? 'aes128gcm',
            ],
        );
    }
}