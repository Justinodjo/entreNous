@extends('layouts.admin')
@section('title', 'Paramètres')
@section('content')
<h1>Paramètres du site</h1>
<form class="card form" method="POST" action="{{ route('admin.settings.update') }}">
@csrf @method('PUT')
<x-input name="season_label" label="Libellé de la saison (page Les dîners)" :value="$values['season_label']" :required="false" />
<x-input name="cancellation_days" type="number" label="Annulation gratuite jusqu'à N jours avant le dîner" :value="$values['cancellation_days']" />
<x-input name="service_fee_fcfa" type="number" label="Frais de service (FCFA)" :value="$values['service_fee_fcfa']" />
<x-input name="contact_phone" label="Téléphone / WhatsApp" :value="$values['contact_phone']" :required="false" />
<x-input name="contact_email" type="email" label="E-mail de contact" :value="$values['contact_email']" :required="false" />
<x-input name="contact_address" label="Adresse (pied de page)" :value="$values['contact_address']" :required="false" />
<x-input name="contact_location" label="Ville, pays (page Contact)" :value="$values['contact_location']" :required="false" />
<x-input name="social_linkedin" type="url" label="Lien LinkedIn" :value="$values['social_linkedin']" :required="false" />
<x-input name="social_instagram" type="url" label="Lien Instagram" :value="$values['social_instagram']" :required="false" />
<x-input name="social_whatsapp" type="url" label="Lien WhatsApp" :value="$values['social_whatsapp']" :required="false" />
<div class="field--wide"><button class="btn btn--primary" type="submit">Enregistrer</button></div>
</form>
@endsection
