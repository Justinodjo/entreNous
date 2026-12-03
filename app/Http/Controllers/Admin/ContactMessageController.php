<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MessageSource;
use App\Enums\MessageStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $messages = ContactMessage::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('source'), fn ($q) => $q->where('source', $request->query('source')))
            ->latest()->paginate(25)->withQueryString();

        return view('admin.messages.index', [
            'messages' => $messages,
            'statuses' => MessageStatus::cases(),
            'sources' => MessageSource::cases(),
        ]);
    }

    public function show(ContactMessage $message): View
    {
        if ($message->status === MessageStatus::New) {
            $message->update(['status' => MessageStatus::Read]);
        }

        return view('admin.messages.show', ['message' => $message, 'statuses' => MessageStatus::cases()]);
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::enum(MessageStatus::class)]]);
        $message->update($data);

        return back()->with('status', 'Statut du message mis à jour.');
    }

    /** Répond par e-mail depuis l'administration ; le message passe en « Traité ». */
    public function reply(Request $request, ContactMessage $message, NotificationService $notifications): RedirectResponse
    {
        if (! $message->email) {
            return back()->withErrors(['reply_body' => 'Ce message ne contient pas d\'adresse e-mail : répondez par téléphone.']);
        }

        $data = $request->validate(['reply_body' => ['required', 'string', 'min:5', 'max:5000']]);

        if (! $notifications->contactReply($message, $data['reply_body'])) {
            return back()->withInput()->withErrors(['reply_body' => 'L\'e-mail n\'a pas pu être envoyé. Vérifiez la configuration de la messagerie.']);
        }

        $message->update([
            'reply_body' => $data['reply_body'],
            'replied_at' => now(),
            'replied_by' => $request->user()->id,
            'status' => MessageStatus::Handled,
        ]);

        return back()->with('status', 'Réponse envoyée à '.$message->email.'.');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('status', 'Message supprimé.');
    }
}