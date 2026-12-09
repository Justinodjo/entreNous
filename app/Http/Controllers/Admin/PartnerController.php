<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PartnerType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PartnerRequest;
use App\Models\Partner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        return view('admin.partners.index', ['partners' => Partner::ordered()->withCount('dinners')->get()]);
    }

    public function create(): View
    {
        return view('admin.partners.form', [
            'partner' => new Partner(['is_active' => true, 'type' => PartnerType::Restaurant, 'sort_order' => 0]),
            'types' => PartnerType::cases(),
        ]);
    }

    public function store(PartnerRequest $request): RedirectResponse
    {
        Partner::create($this->payload($request));

        return redirect()->route('admin.partners.index')->with('status', 'Partenaire créé.');
    }

    public function edit(Partner $partner): View
    {
        return view('admin.partners.form', ['partner' => $partner, 'types' => PartnerType::cases()]);
    }

    public function update(PartnerRequest $request, Partner $partner): RedirectResponse
    {
        $partner->update($this->payload($request, $partner));

        return redirect()->route('admin.partners.index')->with('status', 'Partenaire mis à jour.');
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        if ($partner->dinners()->exists()) {
            return back()->withErrors(['form' => 'Ce partenaire accueille des dîners : désactivez-le plutôt que de le supprimer.']);
        }

        foreach ([$partner->logo_path, $partner->photo_path] as $file) {
            if ($file) {
                Storage::disk('public')->delete($file);
            }
        }
        $partner->delete();

        return redirect()->route('admin.partners.index')->with('status', 'Partenaire supprimé.');
    }

    public function toggle(Partner $partner): RedirectResponse
    {
        $partner->update(['is_active' => ! $partner->is_active]);

        return back()->with('status', $partner->is_active ? 'Partenaire activé.' : 'Partenaire désactivé.');
    }

    private function payload(PartnerRequest $request, ?Partner $partner = null): array
    {
        $data = $request->safe()->except(['logo', 'photo', 'is_active', 'sort_order']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) $request->input('sort_order', 0);

        if ($request->hasFile('logo')) {
            if ($partner?->logo_path) {
                Storage::disk('public')->delete($partner->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('partners', 'public');
        }

        if ($request->hasFile('photo')) {
            if ($partner?->photo_path) {
                Storage::disk('public')->delete($partner->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('partners', 'public');
        }

        return $data;
    }
}