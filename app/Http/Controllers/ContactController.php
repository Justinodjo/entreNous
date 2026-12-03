<?php

namespace App\Http\Controllers;

use App\Enums\ContactSubject;
use App\Enums\MessageSource;
use App\Http\Requests\ContactRequest;
use App\Models\ContactMessage;
use App\Models\Dinner;
use App\Models\Faq;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(Request $request): View
    {
        $subject = ContactSubject::tryFrom((string) $request->query('subject'));
        if (! $subject || ! in_array($subject, ContactSubject::forContact(), true)) {
            $subject = ContactSubject::Question;
        }

        $prefill = '';
        if ($request->filled('dinner') && $dinner = Dinner::published()->where('slug', $request->query('dinner'))->first()) {
            $prefill = 'Liste d\'attente pour le dîner « '.$dinner->title.' '.$dinner->title_accent.' » ('.$dinner->formattedShortDate().').';
        }

        return view('pages.contact', [
            'subjects' => ContactSubject::forContact(),
            'selectedSubject' => $subject,
            'prefill' => $prefill,
            'faqs' => Faq::visible()->ordered()->get(),
        ]);
    }

    public function store(ContactRequest $request, NotificationService $notifications): RedirectResponse
    {
        $message = ContactMessage::create([
            ...$request->validated(),
            'source' => MessageSource::Contact,
            'ip_address' => $request->ip(),
        ]);

        $notifications->contactReceived($message);

        return redirect()->to(route('contact.show').'#formulaire-contact')
            ->with('status', 'Merci, votre message a bien été envoyé. Nous vous répondons sous 48 heures.');
    }
}