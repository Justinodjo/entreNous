@extends('layouts.admin')
@section('title', 'Témoignages')
@section('content')
<h1>Témoignages</h1>
<form class="filters" method="GET">
<label>Statut <select name="status" onchange="this.form.submit()"><option value="">Tous</option>@foreach($statuses as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>@endforeach</select></label>
</form>
<div class="table-wrap"><table>
<tr><th>Témoignage</th><th>Auteur</th><th>Statut</th><th>Modération</th></tr>
@forelse ($testimonials as $t)
<tr>
<td style="max-width:420px">« {{ $t->quote }} »</td>
<td>{{ $t->author_name }}<br><small>{{ $t->author_role }}@if($t->sector) · {{ $t->sector->badgeLabel() }}@endif</small></td>
<td><span class="tag {{ $t->status->value === 'approved' ? 'tag--ok' : ($t->status->value === 'rejected' ? 'tag--ko' : 'tag--warn') }}">{{ $t->status->label() }}</span></td>
<td>
@if ($t->status->value !== 'approved')<form class="inline" method="POST" action="{{ route('admin.testimonials.status', $t) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="approved"><button class="btn btn--sm btn--navy">Publier</button></form>@endif
@if ($t->status->value === 'approved')<form class="inline" method="POST" action="{{ route('admin.testimonials.status', $t) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="pending"><button class="btn btn--sm">Dépublier</button></form>@endif
@if ($t->status->value !== 'rejected')<form class="inline" method="POST" action="{{ route('admin.testimonials.status', $t) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="rejected"><button class="btn btn--sm">Refuser</button></form>@endif
<form class="inline" method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" onsubmit="return confirm('Supprimer ce témoignage ?')">@csrf @method('DELETE')<button class="btn btn--sm btn--danger">Supprimer</button></form>
</td>
</tr>
@empty
<tr><td colspan="4">Aucun témoignage.</td></tr>
@endforelse
</table></div>
<div class="pagination">{{ $testimonials->links() }}</div>
@endsection
