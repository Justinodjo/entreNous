@extends('layouts.admin')
@section('title', 'Dîners')
@section('content')
<div class="bar"><h1>Dîners</h1><a class="btn btn--primary" href="{{ route('admin.dinners.create') }}">Nouveau dîner</a></div>
<form class="filters" method="GET">
<label>Statut <select name="status" onchange="this.form.submit()"><option value="">Tous</option>@foreach($statuses as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>@endforeach</select></label>
</form>
<div class="table-wrap"><table>
<tr><th>Dîner</th><th>Date</th><th>Lieu</th><th>Places</th><th>Statut</th><th></th></tr>
@forelse ($dinners as $dinner)
<tr>
<td><strong>{{ $dinner->title }}</strong><br><span class="tag">{{ $dinner->sector->badgeLabel() }}</span></td>
<td>{{ $dinner->formattedDateTime() }}</td>
<td>{{ $dinner->partner?->name ?? '—' }}</td>
<td>{{ $dinner->seatsTaken() }} / {{ $dinner->capacity }}</td>
<td><span class="tag {{ $dinner->status->value === 'published' ? 'tag--ok' : '' }}">{{ $dinner->status->label() }}</span></td>
<td>
<a class="btn btn--sm" href="{{ route('admin.dinners.edit', $dinner) }}">Modifier</a>
@if ($dinner->status->value !== 'published')
<form class="inline" method="POST" action="{{ route('admin.dinners.status', $dinner) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="published"><button class="btn btn--sm btn--navy">Publier</button></form>
@else
<form class="inline" method="POST" action="{{ route('admin.dinners.status', $dinner) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="draft"><button class="btn btn--sm">Dépublier</button></form>
@endif
@if ($dinner->status->value !== 'archived')
<form class="inline" method="POST" action="{{ route('admin.dinners.status', $dinner) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="archived"><button class="btn btn--sm">Archiver</button></form>
@endif
@can('delete', $dinner)
<form class="inline" method="POST" action="{{ route('admin.dinners.destroy', $dinner) }}" onsubmit="return confirm('Supprimer ce dîner ?')">@csrf @method('DELETE')<button class="btn btn--sm btn--danger">Supprimer</button></form>
@endcan
</td>
</tr>
@empty
<tr><td colspan="6">Aucun dîner.</td></tr>
@endforelse
</table></div>
<div class="pagination">{{ $dinners->links() }}</div>
@endsection
