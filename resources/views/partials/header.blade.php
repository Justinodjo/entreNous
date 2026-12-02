<header class="site-header">
<nav class="nav" aria-label="Navigation principale">
<a class="nav__logo" href="{{ route('home') }}" aria-label="Entre nous · Dîner privé, accueil"><img src="{{ asset('assets/img/logo-entete.png') }}" alt="Entre nous · Dîner privé" width="170" height="62"></a>
<div class="nav__links">
<a href="{{ route('home') }}#concept">Le concept</a>
<a href="{{ route('dinners.index') }}" @if(request()->routeIs('dinners.*')) aria-current="page" @endif>Les dîners</a>
<a href="{{ route('testimonials.index') }}" @if(request()->routeIs('testimonials.*')) aria-current="page" @endif>Ils étaient à table</a>
<a href="{{ route('partners.index') }}" @if(request()->routeIs('partners.*')) aria-current="page" @endif>Restaurants &amp; partenaires</a>
<a href="{{ route('contact.show') }}" @if(request()->routeIs('contact.*')) aria-current="page" @endif>Contact</a>
</div>
<a class="btn btn--red btn--nav" href="{{ route('reservations.create') }}">Réserver ma place</a>
</nav>
</header>
