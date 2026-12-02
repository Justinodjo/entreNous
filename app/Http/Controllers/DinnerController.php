<?php

namespace App\Http\Controllers;

use App\Enums\DinnerStatus;
use App\Models\Dinner;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DinnerController extends Controller
{
    public function index(Request $request): View
    {
        $sectors = Sector::ordered()->get();
        $current = $request->filled('secteur') ? $sectors->firstWhere('slug', $request->query('secteur')) : null;

        $dinners = Dinner::published()->upcoming()
            ->when($current, fn ($q) => $q->where('sector_id', $current->id))
            ->with(['sector', 'partner'])->withSeatsTaken()
            ->orderBy('starts_at')->get();

        return view('pages.dinners', compact('sectors', 'current', 'dinners'));
    }

    public function show(Dinner $dinner): View
    {
        abort_unless($dinner->status === DinnerStatus::Published, 404);

        $dinner->load(['sector', 'partner'])
            ->loadCount(['reservations as seats_taken' => fn ($q) => $q->active()]);

        return view('pages.dinner', compact('dinner'));
    }
}
