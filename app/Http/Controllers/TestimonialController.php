<?php

namespace App\Http\Controllers;

use App\Enums\TestimonialStatus;
use App\Http\Requests\TestimonialRequest;
use App\Models\Dinner;
use App\Models\Sector;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    /** La rubrique est masquée tant que le réglage « testimonials_enabled » est désactivé (design conservé). */
    private function ensureEnabled(): void
    {
        abort_unless(Setting::bool('testimonials_enabled'), 404);
    }

    public function index(): View
    {
        $this->ensureEnabled();

        $pastDinners = Dinner::published()->past()
            ->with(['sector', 'partner'])->withSeatsTaken()
            ->orderByDesc('starts_at')->limit(6)->get();

        $testimonials = Testimonial::approved()->with('sector')->orderByDesc('published_at')->get();

        return view('pages.testimonials', compact('pastDinners', 'testimonials'));
    }

    public function create(): View
    {
        $this->ensureEnabled();

        return view('pages.testimonial-form', ['sectors' => Sector::ordered()->get()]);
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        $this->ensureEnabled();

        // Un témoignage soumis est toujours « en attente » : il n'est publié qu'après modération.
        Testimonial::create([
            ...$request->validated(),
            'status' => TestimonialStatus::Pending,
        ]);

        return redirect()->route('testimonials.create')
            ->with('status', 'Merci ! Votre témoignage sera publié après relecture par notre équipe.');
    }
}