<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MessageSource;
use App\Enums\MessageStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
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

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('status', 'Message supprimé.');
    }
}
