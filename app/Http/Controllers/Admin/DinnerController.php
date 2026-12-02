<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DinnerStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DinnerRequest;
use App\Models\Dinner;
use App\Models\Partner;
use App\Models\Sector;
use App\Services\DinnerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DinnerController extends Controller
{
    public function __construct(private readonly DinnerService $dinners)
    {
    }

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Dinner::class);

        $dinners = Dinner::with(['sector', 'partner'])->withSeatsTaken()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->orderByDesc('starts_at')->paginate(20)->withQueryString();

        return view('admin.dinners.index', ['dinners' => $dinners, 'statuses' => DinnerStatus::cases()]);
    }

    public function create(): View
    {
        $this->authorize('create', Dinner::class);

        return view('admin.dinners.form', $this->formData(new Dinner([
            'capacity' => config('entrenous.default_capacity'),
            'title_accent' => 'à table',
            'status' => DinnerStatus::Draft,
            'starts_at' => now()->addMonth()->setTimeFromTimeString(config('entrenous.default_start_time')),
        ])));
    }

    public function store(DinnerRequest $request): RedirectResponse
    {
        $this->authorize('create', Dinner::class);

        $dinner = Dinner::create($this->payload($request));

        return redirect()->route('admin.dinners.index')->with('status', "Le dîner « {$dinner->title} » a été créé.");
    }

    public function edit(Dinner $dinner): View
    {
        $this->authorize('update', $dinner);

        return view('admin.dinners.form', $this->formData($dinner));
    }

    public function update(DinnerRequest $request, Dinner $dinner): RedirectResponse
    {
        $this->authorize('update', $dinner);

        // Cohérence des capacités : on ne peut pas descendre sous le nombre de places déjà occupées.
        if ((int) $request->input('capacity') < $dinner->seatsTaken()) {
            return back()->withInput()->withErrors([
                'capacity' => "La capacité ne peut pas être inférieure aux {$dinner->seatsTaken()} places déjà réservées.",
            ]);
        }

        $dinner->update($this->payload($request, $dinner));

        return redirect()->route('admin.dinners.index')->with('status', 'Le dîner a été mis à jour.');
    }

    public function destroy(Dinner $dinner): RedirectResponse
    {
        $this->authorize('delete', $dinner);

        if ($dinner->reservations()->exists()) {
            return back()->withErrors(['form' => 'Ce dîner a des réservations : archivez-le plutôt que de le supprimer.']);
        }

        $this->deleteCover($dinner);
        $dinner->delete();

        return redirect()->route('admin.dinners.index')->with('status', 'Le dîner a été supprimé.');
    }

    /** Publier, dépublier (brouillon) ou archiver un dîner. */
    public function status(Request $request, Dinner $dinner): RedirectResponse
    {
        $this->authorize('update', $dinner);

        $data = $request->validate(['status' => ['required', Rule::enum(DinnerStatus::class)]]);
        $dinner->update(['status' => $data['status']]);

        return back()->with('status', 'Statut du dîner mis à jour.');
    }

    private function formData(Dinner $dinner): array
    {
        return [
            'dinner' => $dinner,
            'sectors' => Sector::ordered()->get(),
            'partners' => Partner::ordered()->get(),
            'statuses' => DinnerStatus::cases(),
            'programText' => $this->dinners->programToText($dinner->program),
            'audienceText' => implode("\n", $dinner->audience ?? []),
        ];
    }

    private function payload(DinnerRequest $request, ?Dinner $dinner = null): array
    {
        $data = $request->safe()->except(['audience', 'program', 'cover_image', 'slug']);
        $data['audience'] = $this->dinners->parseLines($request->input('audience'));
        $data['program'] = $this->dinners->parseProgram($request->input('program'));
        $data['slug'] = $request->filled('slug')
            ? $request->input('slug')
            : ($dinner?->slug ?? $this->dinners->uniqueSlug($request->input('title'), $request->input('starts_at')));

        if ($request->hasFile('cover_image')) {
            if ($dinner) {
                $this->deleteCover($dinner);
            }
            $data['cover_image'] = $request->file('cover_image')->store('dinners', 'public');
        }

        return $data;
    }

    private function deleteCover(Dinner $dinner): void
    {
        // Les visuels d'origine (assets/...) ne sont jamais supprimés.
        if ($dinner->cover_image && ! str_starts_with($dinner->cover_image, 'assets/')) {
            Storage::disk('public')->delete($dinner->cover_image);
        }
    }
}
