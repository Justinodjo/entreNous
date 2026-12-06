<header class="site-header">
<nav class="nav" aria-label="Navigation principale" data-nav>
<a class="nav__logo" href="{{ route('home') }}" aria-label="Entre nous · Dîner privé, accueil"><img src="{{ asset('assets/img/logo-entete.png') }}" alt="Entre nous · Dîner privé" width="170" height="62"></a>
<div class="nav__actions">
<a class="btn btn--red btn--nav nav__bar-cta" href="{{ route('reservations.create') }}">Réserver ma place</a>
<button type="button" class="nav__toggle" aria-expanded="false" aria-controls="menu-principal" aria-label="Ouvrir le menu" data-nav-toggle>
<svg class="nav__icon nav__icon--open" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h16"></path></svg>
<svg class="nav__icon nav__icon--close" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"></path></svg>
</button>
</div>
<div class="nav__links" id="menu-principal">
<a href="{{ route('home') }}#concept">Le concept</a>
<a href="{{ route('dinners.index') }}" @if(request()->routeIs('dinners.*')) aria-current="page" @endif>Les dîners</a>
@if (\App\Models\Setting::bool('testimonials_enabled'))<a href="{{ route('testimonials.index') }}" @if(request()->routeIs('testimonials.*')) aria-current="page" @endif>Ils étaient à table</a>@endif
<a href="{{ route('partners.index') }}" @if(request()->routeIs('partners.*')) aria-current="page" @endif>Restaurants &amp; partenaires</a>
<a href="{{ route('contact.show') }}" @if(request()->routeIs('contact.*')) aria-current="page" @endif>Contact</a>
<a class="btn btn--red nav__cta-menu" href="{{ route('reservations.create') }}">Réserver ma place</a>
</div>
</nav>
</header>