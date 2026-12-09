<footer class="footer footer--compact">
<div class="footer__bar">
<img src="{{ asset('assets/img/logo-pied.png') }}" alt="Entre nous · Dîner privé" width="160" height="59">
<div>@if($site['phone']){{ $site['phone'] }} · @endif @if($site['email']){{ $site['email'] }} · @endif#EntreNous #DînerPrivé</div>
@include('partials.social-icons')
<div>© {{ date('Y') }} Entre nous · <a href="{{ route('legal.notice') }}">Mentions légales</a></div>
</div>
</footer>