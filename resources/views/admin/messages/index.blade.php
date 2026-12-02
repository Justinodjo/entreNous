@extends('layouts.admin')
@section('title', 'Messages')
@section('content')
<h1>Messages</h1>
<form class="filters" method="GET">
<label>Statut <select name="status" onchange="this.form.submit()"><option value="">Tous</option>@foreach($statuses as $s)<option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>@endforeach</select></label>
<label>Origine <select name="source" onchange="this.form.submit()"><option value="">Toutes</option>@foreach($sources as $s)<option value="{{ $s->value }}" @selected(request('source') === $s->value)>{{ $s->label() }}</option>@endforeach</select></label>
</form>
<div class="table-wrap"><table>
<tr><th>Date</th><th>De</th><th>Objet</th><th>Origine</th><th>Statut</th></tr>
@forelse ($messages as $m)
<tr>
<td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
<td><a href="{{ route('admin.messages.show', $m) }}">{{ $m->name }}</a></td>
<td>{{ $m->subject->label() }}</td><td>{{ $m->source->label() }}</td>
<td><span class="tag {{ $m->status->value === 'new' ? 'tag--warn' : ($m->status->value === 'handled' ? 'tag--ok' : '') }}">{{ $m->status->label() }}</span></td>
</tr>
@empty
<tr><td colspan="5">Aucun message.</td></tr>
@endforelse
</table></div>
<div class="pagination">{{ $messages->links() }}</div>
@endsection
