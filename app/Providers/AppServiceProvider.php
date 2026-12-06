<?php

namespace App\Providers;

use App\Contracts\PaymentGateway;
use App\Contracts\PushGateway;
use App\Contracts\SmsGateway;
use App\Contracts\WhatsAppGateway;
use App\Models\Dinner;
use App\Models\Reservation;
use App\Models\Setting;
use App\Models\User;
use App\Policies\DinnerPolicy;
use App\Policies\ReservationPolicy;
use App\Policies\UserPolicy;
use App\Services\FedaPayGateway;
use App\Services\MinishlinkPushGateway;
use App\Services\TwilioSmsGateway;
use App\Services\WhatsAppCloudGateway;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PaymentGateway::class, FedaPayGateway::class);
        $this->app->bind(SmsGateway::class, TwilioSmsGateway::class);
        $this->app->bind(WhatsAppGateway::class, WhatsAppCloudGateway::class);
        $this->app->bind(PushGateway::class, MinishlinkPushGateway::class);
    }

    public function boot(): void
    {
        Carbon::setLocale('fr');

        // Autorisations
        Gate::policy(Dinner::class, DinnerPolicy::class);
        Gate::policy(Reservation::class, ReservationPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::define('manage-settings', fn (User $user) => $user->isAdmin());

        // Limitation de débit des formulaires publics (par adresse IP)
        RateLimiter::for('forms', fn (Request $request) => Limit::perMinute(8)->by($request->ip()));

        // Coordonnées et paramètres du site, partagés avec le gabarit public (pied de page, en-têtes de page).
        View::composer(['layouts.public', 'pages.*'], function ($view) {
            $view->with('site', [
                'season' => Setting::get('season_label'),
                'phone' => Setting::get('contact_phone'),
                'email' => Setting::get('contact_email'),
                'address' => Setting::get('contact_address'),
                'location' => Setting::get('contact_location'),
                'linkedin' => Setting::get('social_linkedin'),
                'instagram' => Setting::get('social_instagram'),
                'facebook' => Setting::get('social_facebook'),
                'whatsapp' => Setting::get('social_whatsapp'),
                'cancellation_days' => Setting::int('cancellation_days'),
                'service_fee' => Setting::int('service_fee_fcfa'),
            ]);
        });
    }
}