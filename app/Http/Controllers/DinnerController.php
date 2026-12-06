<?php

namespace App\Http\Controllers;

use App\Enums\DinnerStatus;
use App\Models\Dinner;
use App\Models\Sector;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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

        $calendar = $this->seasonCalendar();

        return view('pages.dinners', compact('sectors', 'current', 'dinners', 'calendar'));
    }

    /**
     * Calendrier de la saison (config entrenous.season_calendar) : chaque édition renvoie vers son dîner publié, s'il existe.
     *
     * @return list<array{month: string, label: string, day: string|null, dinner: Dinner|null}>
     */
    private function seasonCalendar(): array
    {
        $upcoming = Dinner::published()->upcoming()->with('sector')->orderBy('starts_at')->get();

        return collect(config('entrenous.season_calendar'))->map(function (array $edition) use ($upcoming) {
            $date = $edition['date'] ? Carbon::parse($edition['date'])->locale('fr') : null;

            $dinner = $upcoming->first(fn (Dinner $d) => $d->sector?->slug === $edition['sector']
                && ($date === null || $d->starts_at->isSameMonth($date)));

            return [
                'month' => $date ? ucfirst($date->translatedFormat('F Y')) : 'Date à venir',
                'label' => $edition['label'],
                'day' => $date ? ucfirst($date->translatedFormat('l j F')) : null,
                'dinner' => $dinner,
            ];
        })->all();
    }

    public function show(Dinner $dinner): View
    {
        abort_unless($dinner->status === DinnerStatus::Published, 404);

        $dinner->load(['sector', 'partner'])
            ->loadCount(['reservations as seats_taken' => fn ($q) => $q->active()]);

        return view('pages.dinner', compact('dinner'));
    }
}