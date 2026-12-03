<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<script>document.documentElement.classList.add('js')</script>
<title>@yield('title', 'Administration') · Entre nous</title>
<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin">
<div class="shell">
<aside class="side">
<div class="side__top">
<a class="side__brand" href="{{ route('admin.dashboard') }}"><img src="{{ asset('assets/img/logo-pied.png') }}" alt="Entre nous · Administration"></a>
<button type="button" class="side__toggle" aria-expanded="false" aria-controls="admin-menu" aria-label="Ouvrir le menu" data-side-toggle>
<svg class="side__icon side__icon--open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
<svg class="side__icon side__icon--close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"></path></svg>
</button>
</div>
<div class="side__menu" id="admin-menu">
<nav aria-label="Administration">
@php
    $items = [
        ['admin.dashboard', 'Tableau de bord', 'admin.dashboard'],
        ['admin.dinners.index', 'Dîners', 'admin.dinners.*'],
        ['admin.reservations.index', 'Réservations', 'admin.reservations.*'],
        ['admin.partners.index', 'Partenaires', 'admin.partners.*'],
        ['admin.testimonials.index', 'Témoignages', 'admin.testimonials.*'],
        ['admin.messages.index', 'Messages', 'admin.messages.*'],
        ['admin.faqs.index', 'FAQ', 'admin.faqs.*'],
    ];
    if (auth()->user()->isAdmin()) {
        $items[] = ['admin.users.index', 'Utilisateurs', 'admin.users.*'];
        $items[] = ['admin.settings.edit', 'Paramètres', 'admin.settings.*'];
    }
@endphp
@foreach ($items as [$route, $label, $pattern])
<a href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
@endforeach
<a href="{{ route('home') }}" target="_blank" rel="noopener">Voir le site <x-icon name="external" :size="13" /></a>
</nav>
<div class="side__user">{{ auth()->user()->name }} ({{ auth()->user()->role->label() }})<br>
<form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit">Se déconnecter</button></form></div>
@if (config('services.webpush.public_key'))
<div class="side__user">
<button type="button" data-push-subscribe data-vapid-key="{{ config('services.webpush.public_key') }}" data-push-url="{{ route('admin.push.store') }}" data-sw-url="{{ asset('sw.js') }}" data-csrf="{{ csrf_token() }}">Activer les notifications</button>
<p data-push-status></p>
</div>
@endif
</div>
</aside>
<main class="main">
<x-form-alert />
@yield('content')
</main>
</div>
<script src="{{ asset('assets/js/admin.js') }}" defer></script>
@if (config('services.webpush.public_key'))
<script src="{{ asset('assets/js/push.js') }}" defer></script>
@endif
</body>
</html><!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<script>document.documentElement.classList.add('js')</script>
<title>@yield('title', 'Administration') · Entre nous</title>
<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin">
<div class="shell">
<aside class="side">
<div class="side__top">
<a class="side__brand" href="{{ route('admin.dashboard') }}"><img src="{{ asset('assets/img/logo-pied.png') }}" alt="Entre nous · Administration"></a>
<button type="button" class="side__toggle" aria-expanded="false" aria-controls="admin-menu" aria-label="Ouvrir le menu" data-side-toggle>
<svg class="side__icon side__icon--open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
<svg class="side__icon side__icon--close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"></path></svg>
</button>
</div>
<div class="side__menu" id="admin-menu">
<nav aria-label="Administration">
@php
    $items = [
        ['admin.dashboard', 'Tableau de bord', 'admin.dashboard'],
        ['admin.dinners.index', 'Dîners', 'admin.dinners.*'],
        ['admin.reservations.index', 'Réservations', 'admin.reservations.*'],
        ['admin.partners.index', 'Partenaires', 'admin.partners.*'],
        ['admin.testimonials.index', 'Témoignages', 'admin.testimonials.*'],
        ['admin.messages.index', 'Messages', 'admin.messages.*'],
        ['admin.faqs.index', 'FAQ', 'admin.faqs.*'],
    ];
    if (auth()->user()->isAdmin()) {
        $items[] = ['admin.users.index', 'Utilisateurs', 'admin.users.*'];
        $items[] = ['admin.settings.edit', 'Paramètres', 'admin.settings.*'];
    }
@endphp
@foreach ($items as [$route, $label, $pattern])
<a href="{{ route($route) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif>{{ $label }}</a>
@endforeach
<a href="{{ route('home') }}" target="_blank" rel="noopener">Voir le site <x-icon name="external" :size="13" /></a>
</nav>
<div class="side__user">{{ auth()->user()->name }} ({{ auth()->user()->role->label() }})<br>
<form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit">Se déconnecter</button></form></div>
@if (config('services.webpush.public_key'))
<div class="side__user">
<button type="button" data-push-subscribe data-vapid-key="{{ config('services.webpush.public_key') }}" data-push-url="{{ route('admin.push.store') }}" data-sw-url="{{ asset('sw.js') }}" data-csrf="{{ csrf_token() }}">Activer les notifications</button>
<p data-push-status></p>
</div>
@endif
</div>
</aside>
<main class="main">
<x-form-alert />
@yield('content')
</main>
</div>
<script src="{{ asset('assets/js/admin.js') }}" defer></script>
@if (config('services.webpush.public_key'))
<script src="{{ asset('assets/js/push.js') }}" defer></script>
@endif
</body>
</html>