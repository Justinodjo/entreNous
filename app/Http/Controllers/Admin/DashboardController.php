<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DinnerStatus;
use App\Enums\MessageStatus;
use App\Enums\PaymentStatus;
use App\Enums\TestimonialStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Dinner;
use App\Models\Reservation;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $active = Reservation::active();

        return view('admin.dashboard', [
            'stats' => [
                'published_dinners' => Dinner::published()->upcoming()->count(),
                'draft_dinners' => Dinner::where('status', DinnerStatus::Draft->value)->count(),
                'active_reservations' => (clone $active)->count(),
                'unpaid_reservations' => Reservation::active()->where('payment_status', PaymentStatus::Pending->value)->count(),
                'revenue' => (int) Reservation::where('payment_status', PaymentStatus::Paid->value)->sum('total_fcfa'),
                'new_messages' => ContactMessage::where('status', MessageStatus::New->value)->count(),
                'pending_testimonials' => Testimonial::where('status', TestimonialStatus::Pending->value)->count(),
            ],
            'upcoming' => Dinner::published()->upcoming()->with('sector')->withSeatsTaken()->orderBy('starts_at')->limit(6)->get(),
            'latest' => Reservation::with('dinner')->latest()->limit(8)->get(),
        ]);
    }
}
