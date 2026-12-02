<?php

namespace App\Http\Controllers\Admin;

use App\Enums\TestimonialStatus;
use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(Request $request): View
    {
        $testimonials = Testimonial::with('sector')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->orderByRaw("case status when 'pending' then 0 else 1 end")
            ->latest()->paginate(20)->withQueryString();

        return view('admin.testimonials.index', [
            'testimonials' => $testimonials,
            'statuses' => TestimonialStatus::cases(),
        ]);
    }

    /** Modération : approuver (publier), refuser ou remettre en attente (dépublier). */
    public function status(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::enum(TestimonialStatus::class)]]);
        $status = TestimonialStatus::from($data['status']);

        $testimonial->update([
            'status' => $status,
            'published_at' => $status === TestimonialStatus::Approved ? ($testimonial->published_at ?? now()) : null,
        ]);

        return back()->with('status', 'Témoignage : '.mb_strtolower($status->label()).'.');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return back()->with('status', 'Témoignage supprimé.');
    }
}
