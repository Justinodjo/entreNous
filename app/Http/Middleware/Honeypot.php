<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protection anti-spam des formulaires publics :
 *  - champ « piège » (website_url) invisible, qui doit rester vide ;
 *  - horodatage chiffré (_t) : un envoi plus rapide que le délai minimal est rejeté.
 * Les champs sont produits par le composant <x-honeypot />.
 */
class Honeypot
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('POST')) {
            return $next($request);
        }

        $minSeconds = (int) config('entrenous.honeypot_min_seconds', 3);

        $trapTriggered = filled($request->input('website_url'));

        $tooFast = true;
        try {
            $startedAt = (int) Crypt::decryptString((string) $request->input('_t'));
            $tooFast = (now()->timestamp - $startedAt) < $minSeconds;
        } catch (DecryptException) {
            $tooFast = true;
        }

        if ($trapTriggered || $tooFast) {
            return back()
                ->withInput($request->except(['website_url', '_t']))
                ->withErrors(['form' => 'Votre envoi n\'a pas pu être validé. Merci de patienter quelques secondes puis de réessayer.']);
        }

        return $next($request);
    }
}
