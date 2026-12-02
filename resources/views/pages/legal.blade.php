@extends('layouts.public')

@section('title', ($kind === 'privacy' ? 'Confidentialité' : 'Mentions légales').' – Entre nous · Dîner privé')

@section('content')
<section class="legal">
@if ($kind === 'privacy')
<h1 class="h1-contact">Confidentialité</h1>
<p>Les informations que vous nous confiez (formulaires de réservation, de contact, de partenariat, lettre d'information et témoignages) servent uniquement à organiser les dîners, à répondre à vos demandes et, si vous y avez consenti, à vous informer des prochaines éditions.</p>
<h2>Données collectées</h2>
<p>Identité, coordonnées professionnelles, difficulté que vous souhaitez partager, régime alimentaire éventuel, mode de paiement choisi et adresse IP des formulaires (à des fins anti-spam).</p>
<h2>Vos droits</h2>
<p>Vous pouvez demander l'accès, la rectification ou la suppression de vos données en nous écrivant via la <a href="{{ route('contact.show') }}">page Contact</a>.</p>
<p class="legal__note">Texte à valider et à compléter par l'éditeur du site (durées de conservation, responsable de traitement, autorité de protection des données applicable).</p>
@else
<h1 class="h1-contact">Mentions légales</h1>
<h2>Éditeur du site</h2>
<p>Entre nous · Dîner privé@if($site['address']) — {{ $site['address'] }}@endif @if($site['email'])<br>E-mail : {{ $site['email'] }}@endif @if($site['phone'])<br>Téléphone : {{ $site['phone'] }}@endif</p>
<h2>Propriété intellectuelle</h2>
<p>Les textes, visuels et logos du site sont la propriété d'Entre nous · Dîner privé et de ses partenaires.</p>
<p class="legal__note">Texte à compléter par l'éditeur du site (raison sociale, numéro d'immatriculation, directeur de la publication, hébergeur).</p>
@endif
</section>
@endsection
