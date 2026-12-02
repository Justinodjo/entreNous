@extends('layouts.admin')
@section('title', 'Réservations')
@section('content')
<div class="bar"><h1>Réservations</h1><a class="btn" href="{{ route('admin.reservations.export', request()->query()) }}">Exporter en CSV</a></div>
<form class="filters" method="GET">
<label>Dîner <select name="dinner"><option value="">Tous</option>@foreach($dinners as $d)<option value="{{ $d->id }}" @selected((string) request('dinner') === (string) $d->id)>{{ $d->title }} ({{ $d->starts_at?->format('d/m/Y') }})</option>@endforeach</select></label>
<label>Statut <select name="status"><option value="">Tous</option>@foreach($statuses as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>@endforeach</select></label>
<label>Recherche <input type="search" name="q" value="{{ request('q') }}" placeholder="Réf., nom, e-mail…"></label>
<button class="btn btn--navy" type="submit">Filtrer</button>
</form>
<div class="table-wrap"><table>
<tr><th>Réf.</th><th>Convive</th><th>Dîner</th><th>Total</th><th>Paiement</th><th>Statut</th></tr>
@forelse ($reservations as $r)
<tr>
<td><a href="{{ route('admin.reservations.show', $r) }}">{{ $r->reference }}</a></td>
<td>{{ $r->fullName() }}<br><small>{{ $r->email }}</small></td>
<td>{{ $r->dinner->title }}</td>
<td>{{ number_format($r->total_fcfa, 0, ',', ' ') }} FCFA</td>
<td><span class="tag {{ $r->payment_status->value === 'paid' ? 'tag--ok' : 'tag--warn' }}">{{ $r->payment_status->label() }}</span></td>
<td><span class="tag {{ $r->status->value === 'cancelled' ? 'tag--ko' : ($r->status->value === 'confirmed' ? 'tag--ok' : '') }}">{{ $r->status->label() }}</span></td>
</tr>
@empty
<tr><td colspan="6">Aucune réservation.</td></tr>
@endforelse
</table></div>
<div class="pagination">{{ $reservations->links() }}</div>
@endsection
