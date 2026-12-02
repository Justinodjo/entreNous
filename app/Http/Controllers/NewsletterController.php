<?php

namespace App\Http\Controllers;

use App\Http\Requests\NewsletterRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;

class NewsletterController extends Controller
{
    public function store(NewsletterRequest $request): RedirectResponse
    {
        NewsletterSubscriber::firstOrCreate(
            ['email' => $request->validated('email')],
            ['ip_address' => $request->ip(), 'subscribed_at' => now()],
        );

        // Même réponse que l'adresse soit nouvelle ou déjà inscrite (pas de fuite d'information).
        return redirect()->to(route('home').'#reserver')
            ->with('newsletter_status', 'Merci ! Vous recevrez en priorité les dates des prochains dîners.');
    }
}
