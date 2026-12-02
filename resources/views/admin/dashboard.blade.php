@extends('layouts.admin')
@section('title', 'Tableau de bord')
@section('content')
<h1>Tableau de bord</h1>
<div class="cards">
<div class="stat"><b>{{ $stats['published_dinners'] }}</b><span>Dîners à venir publiés</span></div>
<div class="stat"><b>{{ $stats['draft_dinners'] }}</b><span>Dîners en brouillon</span></div>
<div class="stat"><b>{{ $stats['active_reservations'] }}</b><span>Réservations actives</span></div>
<div class="stat"><b>{{ $stats['unpaid_reservations'] }}</b><span>Paiements à recevoir</span></div>
<div class="stat"><b>{{ number_format($stats['revenue'], 0, ',', ' ') }}</b><span>FCFA encaissés</span></div>
<div class="stat"><b>{{ $stats['new_messages'] }}</b><span><a href="{{ route('admin.messages.index', ['status' => 'new']) }}">Nouveaux messages</a></span></div>
<div class="stat"><b>{{ $stats['pending_testimonials'] }}</b><span><a href="{{ route('admin.testimonials.index', ['status' => 'pending']) }}">Témoignages à modérer</a></span></div>
</div>
<h2>Prochains dîners</h2>
<div class="table-wrap"><table>
<tr><th>Dîner</th><th>Date</th><th>Places</th></tr>
@forelse ($upcoming as $dinner)
<tr><td><a href="{{ route('admin.dinners.edit', $dinner) }}">{{ $dinner->title }}</a> <span class="tag">{{ $dinner->sector->badgeLabel() }}</span></td><td>{{ $dinner->formattedDateTime() }}</td><td>{{ $dinner->seatsTaken() }} / {{ $dinner->capacity }}</td></tr>
@empty
<tr><td colspan="3">Aucun dîner à venir.</td></tr>
@endforelse
</table></div>
<h2>Dernières réservations</h2>
<div class="table-wrap"><table>
<tr><th>Réf.</th><th>Convive</th><th>Dîner</th><th>Statut</th></tr>
@forelse ($latest as $r)
<tr><td><a href="{{ route('admin.reservations.show', $r) }}">{{ $r->reference }}</a></td><td>{{ $r->fullName() }}</td><td>{{ $r->dinner->title }}</td><td>{{ $r->status->label() }}</td></tr>
@empty
<tr><td colspan="4">Aucune réservation.</td></tr>
@endforelse
</table></div>
@endsection
