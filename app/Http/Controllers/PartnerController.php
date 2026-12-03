<?php

namespace App\Http\Controllers;

use App\Enums\MessageSource;
use App\Http\Requests\PartnerContactRequest;
use App\Models\ContactMessage;
use App\Models\Partner;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PartnerController extends Controller
{
    public function index(): View
    {
        return view('pages.partners', [
            'partners' => Partner::active()->ordered()->get(),
        ]);
    }

    public function store(PartnerContactRequest $request, NotificationService $notifications): RedirectResponse
    {
        $message = ContactMessage::create([
            'source' => MessageSource::Partners,
            'subject' => $request->validated('subject'),
            'name' => $request->validated('name'),
            'company' => $request->validated('company'),
            'phone' => $request->validated('phone'),
            'message' => $request->validated('message') ?? '',
            'ip_address' => $request->ip(),
        ]);

        $notifications->contactReceived($message);

        return redirect()->to(route('partners.index').'#formulaire')
            ->with('status', 'Merci ! Nous vous recontactons sous 48 heures.');
    }
}