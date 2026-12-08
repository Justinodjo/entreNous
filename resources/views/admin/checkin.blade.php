@extends('layouts.admin')
@section('title', 'Entrée')
@section('content')
<div class="bar"><h1>Entrée {{ $reservation->reference }}</h1><a class="btn" href="{{ route('admin.reservations.show', $reservation) }}">Fiche réservation</a></div>
@if (session('status'))<div class="notice notice--ok" role="status">{{ session('status') }}</div>@endif
@if ($state === 'valid')
<div class="checkin checkin--ok" role="status"><strong>Pass valide</strong><span>Le convive peut entrer.</span></div>
@elseif ($state === 'used')
<div class="checkin checkin--used" role="status"><strong>Déjà validé</strong><span>Entré le {{ $reservation->checked_in_at->format('d/m/Y') }} à {{ $reservation->checked_in_at->format('H:i') }}.</span></div>
@else
<div class="checkin checkin--bad" role="alert"><strong>Pass non valide</strong><span>{{ $problem }}</span></div>
@endif
<div class="card">
<dl class="dl">
<dt>Convive</dt><dd>{{ $reservation->fullName() }}</dd>
<dt>Entreprise</dt><dd>{{ $reservation->company ?: '—' }}</dd>
<dt>Dîner</dt><dd>{{ $reservation->dinner->title }} {{ $reservation->dinner->title_accent }}</dd>
<dt>Date</dt><dd>{{ $reservation->dinner->formattedDateTime() }}</dd>
<dt>Téléphone</dt><dd>{{ $reservation->phone }}</dd>
</dl>
</div>
@if ($state === 'valid')
<form method="POST" action="{{ route('admin.checkin.store', $reservation->pass_code) }}">
@csrf
<button class="btn btn--primary checkin__button" type="submit">Valider l'entrée</button>
</form>
@endif
@endsection