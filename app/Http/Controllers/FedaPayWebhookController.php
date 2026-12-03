<?php

namespace App\Http\Controllers;

use App\Contracts\PaymentGateway;
use App\Exceptions\InvalidWebhookException;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Throwable;

/**
 * Webhook FedaPay (POST /webhooks/fedapay, exclu du CSRF). À déclarer dans le tableau de bord FedaPay
 * avec les événements transaction.approved, transaction.declined et transaction.canceled.
 * Toute réponse non 2xx déclenche jusqu'à 9 nouvelles tentatives côté FedaPay.
 */
class FedaPayWebhookController extends Controller
{
    public function __invoke(Request $request, PaymentGateway $gateway, PaymentService $payments): Response
    {
        try {
            $event = $gateway->parseWebhook($request->getContent(), $request->header('X-FEDAPAY-SIGNATURE'));
        } catch (InvalidWebhookException) {
            return response('Signature invalide.', 400);
        }

        if ($event['transaction_id'] !== null) {
            try {
                $payments->syncFromProvider($event['transaction_id']);
            } catch (Throwable $e) {
                report($e);

                return response('Erreur temporaire.', 500); // FedaPay réessaiera
            }
        }

        return response('OK', 200);
    }
}