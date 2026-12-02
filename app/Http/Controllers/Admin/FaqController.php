<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqRequest;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        return view('admin.faqs.index', ['faqs' => Faq::ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.faqs.form', ['faq' => new Faq(['is_visible' => true, 'sort_order' => (int) Faq::max('sort_order') + 1])]);
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        Faq::create($this->payload($request));

        return redirect()->route('admin.faqs.index')->with('status', 'Question ajoutée.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', compact('faq'));
    }

    public function update(FaqRequest $request, Faq $faq): RedirectResponse
    {
        $faq->update($this->payload($request));

        return redirect()->route('admin.faqs.index')->with('status', 'Question mise à jour.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')->with('status', 'Question supprimée.');
    }

    private function payload(FaqRequest $request): array
    {
        return [
            'question' => $request->input('question'),
            'answer' => $request->input('answer'),
            'sort_order' => (int) $request->input('sort_order', 0),
            'is_visible' => $request->boolean('is_visible'),
        ];
    }
}
