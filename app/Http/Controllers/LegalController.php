<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class LegalController extends Controller
{
    public function notice(): View
    {
        return view('pages.legal', ['kind' => 'notice']);
    }

    public function privacy(): View
    {
        return view('pages.legal', ['kind' => 'privacy']);
    }
}
