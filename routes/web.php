<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DinnerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\FedaPayWebhookController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\PassController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Site public
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/diners', [DinnerController::class, 'index'])->name('dinners.index');
Route::get('/diners/{dinner}', [DinnerController::class, 'show'])->name('dinners.show');

Route::get('/reservation', [ReservationController::class, 'create'])->name('reservations.create');
Route::post('/reservation', [ReservationController::class, 'store'])
    ->middleware(['throttle:forms', 'honeypot'])->name('reservations.store');
Route::get('/reservation/{reference}/{token}', [ReservationController::class, 'show'])->name('reservations.show');
Route::get('/reservation/{reference}/{token}/agenda.ics', [ReservationController::class, 'calendar'])->name('reservations.calendar');
Route::post('/reservation/{reference}/{token}/annuler', [ReservationController::class, 'cancel'])
    ->middleware('throttle:forms')->name('reservations.cancel');

Route::get('/reservation/{reference}/{token}/pass', [PassController::class, 'show'])->name('reservations.pass');
Route::get('/reservation/{reference}/{token}/pass.pdf', [PassController::class, 'pdf'])
    ->middleware('throttle:forms')->name('reservations.pass.pdf');
Route::post('/reservation/{reference}/{token}/payer', [PaymentController::class, 'checkout'])
    ->middleware('throttle:forms')->name('reservations.pay');
Route::get('/reservation/{reference}/{token}/paiement/retour', [PaymentController::class, 'return'])->name('payments.return');
Route::post('/reservation/{reference}/{token}/notifications', [PushSubscriptionController::class, 'storeClient'])
    ->middleware('throttle:forms')->name('reservations.push');
Route::post('/webhooks/fedapay', FedaPayWebhookController::class)->name('webhooks.fedapay');

Route::get('/partenaires', [PartnerController::class, 'index'])->name('partners.index');
Route::post('/partenaires', [PartnerController::class, 'store'])
    ->middleware(['throttle:forms', 'honeypot'])->name('partners.store');

Route::get('/temoignages', [TestimonialController::class, 'index'])->name('testimonials.index');
Route::get('/temoignages/partager', [TestimonialController::class, 'create'])->name('testimonials.create');
Route::post('/temoignages', [TestimonialController::class, 'store'])
    ->middleware(['throttle:forms', 'honeypot'])->name('testimonials.store');

Route::get('/contact', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware(['throttle:forms', 'honeypot'])->name('contact.store');

Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->middleware(['throttle:forms', 'honeypot'])->name('newsletter.store');

Route::get('/mentions-legales', [LegalController::class, 'notice'])->name('legal.notice');
Route::get('/confidentialite', [LegalController::class, 'privacy'])->name('legal.privacy');

/*
|--------------------------------------------------------------------------
| Administration
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/connexion', [LoginController::class, 'show'])->middleware('guest')->name('login');
    Route::post('/connexion', [LoginController::class, 'store'])->middleware('guest')->name('login.store');
    Route::post('/deconnexion', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', Admin\DashboardController::class)->name('dashboard');

        Route::resource('dinners', Admin\DinnerController::class)->except('show');
        Route::patch('dinners/{dinner}/status', [Admin\DinnerController::class, 'status'])->name('dinners.status');

        Route::get('reservations/export', [Admin\ReservationController::class, 'export'])->name('reservations.export');
        Route::resource('reservations', Admin\ReservationController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::post('reservations/{reservation}/payee', [Admin\ReservationController::class, 'markPaid'])->name('reservations.paid');
        Route::post('reservations/{reservation}/annuler', [Admin\ReservationController::class, 'cancel'])->name('reservations.cancel');

        Route::resource('partners', Admin\PartnerController::class)->except('show');
        Route::patch('partners/{partner}/toggle', [Admin\PartnerController::class, 'toggle'])->name('partners.toggle');

        Route::get('testimonials', [Admin\TestimonialController::class, 'index'])->name('testimonials.index');
        Route::patch('testimonials/{testimonial}/status', [Admin\TestimonialController::class, 'status'])->name('testimonials.status');
        Route::delete('testimonials/{testimonial}', [Admin\TestimonialController::class, 'destroy'])->name('testimonials.destroy');

        Route::resource('messages', Admin\ContactMessageController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::post('push', [PushSubscriptionController::class, 'storeAdmin'])->name('push.store');
        Route::get('entree/{code}', [Admin\CheckInController::class, 'show'])->name('checkin.show');
        Route::post('entree/{code}', [Admin\CheckInController::class, 'store'])->name('checkin.store');
        Route::post('messages/{message}/repondre', [Admin\ContactMessageController::class, 'reply'])->name('messages.reply');

        Route::resource('faqs', Admin\FaqController::class)->except('show');

        Route::resource('users', Admin\UserController::class)->except('show');

        Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});