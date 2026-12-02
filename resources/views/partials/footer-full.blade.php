<footer class="footer">
<div class="footer__grid">
<img class="footer__logo" src="{{ asset('assets/img/logo-pied.png') }}" alt="Entre nous · Dîner privé" width="170" height="62">
<div class="footer__col">
<div class="footer__title">Contact</div>
@if($site['address'])<div>{{ $site['address'] }}</div>@endif
@if($site['phone'] || $site['email'])<div>{{ $site['phone'] }}@if($site['phone'] && $site['email']) · @endif{{ $site['email'] }}</div>@endif
@unless($site['address'] || $site['phone'] || $site['email'])<div><a href="{{ route('contact.show') }}">Nous écrire</a></div>@endunless
</div>
<div class="footer__col footer__col--social">
<div class="footer__title">Suivez-nous</div>
<div class="footer__social">
@if($site['linkedin'])<a href="{{ $site['linkedin'] }}" target="_blank" rel="noopener">LinkedIn</a>@endif
@if($site['instagram'])<a href="{{ $site['instagram'] }}" target="_blank" rel="noopener">Instagram</a>@endif
@if($site['whatsapp'])<a href="{{ $site['whatsapp'] }}" target="_blank" rel="noopener">WhatsApp</a>@endif
</div>
<div class="footer__tags">#EntreNous #DînerPrivé</div>
</div>
</div>
<div class="footer__legal">
<div>© {{ date('Y') }} Entre nous · Dîner privé</div>
<div class="footer__legal-links"><a href="{{ route('legal.notice') }}">Mentions légales</a><a href="{{ route('legal.privacy') }}">Confidentialité</a></div>
</div>
</footer>
