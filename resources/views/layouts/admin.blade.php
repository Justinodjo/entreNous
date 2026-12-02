<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>@yield('title', 'Administration') · Entre nous</title>
<link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>
<body class="admin">
<div class="shell">
<aside class="side">
<a class="side__brand" href="{{ route('admin.dashboard') }}"><img src="{{ asset('assets/img/logo-pied.png') }}" alt="Entre nous · Administration"></a>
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
<a href="{{ route('home') }}" target="_blank" rel="noopener">Voir le site ↗</a>
</nav>
<div class="side__user">{{ auth()->user()->name }} ({{ auth()->user()->role->label() }})<br>
<form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit">Se déconnecter</button></form></div>
</aside>
<main class="main">
<x-form-alert />
@yield('content')
</main>
</div>
</body>
</html>
