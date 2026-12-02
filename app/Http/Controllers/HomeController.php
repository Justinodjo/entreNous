<?php

namespace App\Http\Controllers;

use App\Models\Dinner;
use App\Models\Sector;
use App\Models\Testimonial;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $next = Dinner::published()->upcoming()
            ->with(['sector', 'partner'])->withSeatsTaken()
            ->orderBy('starts_at')->first();

        return view('pages.home', [
            'next' => $next,
            'sectors' => Sector::ordered()->get(),
            'testimonials' => Testimonial::approved()->orderByDesc('published_at')->limit(3)->get(),
        ]);
    }
}
