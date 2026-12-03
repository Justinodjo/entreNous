@extends('layouts.admin')
@section('title', 'Réservation '.$reservation->reference)
@section('content')
<div class="bar"><h1>Réservation {{ $reservation->reference }}</h1><a class="btn" href="{{ route('admin.reservations.index') }}">← Retour</a></div>
<div class="card">
<dl class="dl">
<dt>Dîner</dt><dd>{{ $reservation->dinner->title }} — {{ $reservation->dinner->formattedDateTime() }}</dd>
<dt>Convive</dt><dd>{{ $reservation->fullName() }}</dd>
<dt>Fonction / structure</dt><dd>{{ $reservation->job_title }} · {{ $reservation->company }}</dd>
<dt>Téléphone</dt><dd>{{ $reservation->phone }}</dd>
<dt>E-mail</dt><dd>{{ $reservation->email }}</dd>
<dt>Difficulté à partager</dt><dd>{{ $reservation->challenge }}</dd>
<dt>Régime alimentaire</dt><dd>{{ $reservation->dietary_notes ?: '—' }}</dd>
<dt>Mode de paiement</dt><dd>{{ $reservation->payment_method->label() }}</dd>
<dt>Montant</dt><dd>{{ number_format($reservation->price_fcfa, 0, ',', ' ') }} + {{ number_format($reservation->service_fee_fcfa, 0, ',', ' ') }} frais = <strong>{{ number_format($reservation->total_fcfa, 0, ',', ' ') }} FCFA</strong></dd>
<dt>Créée le</dt><dd>{{ $reservation->created_at->format('d/m/Y H:i') }}</dd>
</dl>
</div>
<form class="card form" method="POST" action="{{ route('admin.reservations.update', $reservation) }}">
@csrf @method('PUT')
<label class="field">Statut
<select name="status" class="input">@foreach($statuses as $s)<option value="{{ $s->value }}" @selected(old('status', $reservation->status->value) === $s->value)>{{ $s->label() }}</option>@endforeach</select></label>
<label class="field">Paiement
<select name="payment_status" class="input">@foreach($paymentStatuses as $s)<option value="{{ $s->value }}" @selected(old('payment_status', $reservation->payment_status->value) === $s->value)>{{ $s->label() }}</option>@endforeach</select></label>
<x-input name="admin_notes" type="textarea" :rows="3" label="Notes internes" :value="$reservation->admin_notes" :required="false" class="field--wide" />
<div class="field--wide"><button class="btn btn--primary" type="submit">Enregistrer</button></div>
</form>
<div class="card">
@if ($reservation->payment_status->value === 'pending' && ! $reservation->isCancelled())
<form class="inline" method="POST" action="{{ route('admin.reservations.paid', $reservation) }}">@csrf<button class="btn btn--navy">Marquer comme payée</button></form>
@endif
@unless ($reservation->isCancelled())
<form class="inline" method="POST" action="{{ route('admin.reservations.cancel', $reservation) }}" onsubmit="return confirm('Annuler cette réservation ?')">@csrf<button class="btn btn--danger">Annuler la réservation</button></form>
@endunless
@can('delete', $reservation)
<form class="inline" method="POST" action="{{ route('admin.reservations.destroy', $reservation) }}" onsubmit="return confirm('Supprimer définitivement ?')">@csrf @method('DELETE')<button class="btn btn--danger">Supprimer</button></form>
@endcan
</div>
@if ($reservation->payments->isNotEmpty())
<div class="card">
<strong>Tentatives de paiement en ligne</strong>
<ul>
@foreach ($reservation->payments->sortByDesc('id') as $payment)
<li>{{ $payment->created_at->format('d/m/Y H:i') }} · {{ number_format($payment->amount_fcfa, 0, ',', ' ') }} FCFA · {{ $payment->status->label() }} · transaction {{ $payment->provider_transaction_id ?: '—' }}</li>
@endforeach
</ul>
</div>
@endif
@endsection