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
@if($site['instagram'])<a class="footer__icon" href="{{ $site['instagram'] }}" target="_blank" rel="noopener" aria-label="Instagram"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"></circle></svg></a>@endif
@if($site['facebook'])<a class="footer__icon" href="{{ $site['facebook'] }}" target="_blank" rel="noopener" aria-label="Facebook"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M15 3h-2.5A4.5 4.5 0 0 0 8 7.5V10H5v4h3v7h4v-7h3l1-4h-4V7.5A.5.5 0 0 1 12.5 7H15z"></path></svg></a>@endif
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