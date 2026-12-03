<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Entre nous · Dîner privé')</title>
<meta name="description" content="@yield('description', 'Un dîner privé qui rassemble des professionnels d\'un même secteur autour d\'une table unique.')">
<script>document.documentElement.classList.add('js')</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Playfair+Display:ital,wght@0,400;0,600;1,400&amp;family=Yellowtail&amp;display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}?v={{ filemtime(public_path('assets/css/app.css')) }}">
@stack('head')
</head>
<body class="site">
<a class="skip-link" href="#contenu">Aller au contenu</a>

@include('partials.header')

<main id="contenu">
@yield('content')
</main>

@hasSection('footer-full')
    @include('partials.footer-full')
@else
    @include('partials.footer')
@endif

<script src="{{ asset('assets/js/app.js') }}" defer></script>
@stack('scripts')
</body>
</html>