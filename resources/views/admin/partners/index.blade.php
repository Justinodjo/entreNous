@extends('layouts.admin')
@section('title', 'Partenaires')
@section('content')
<div class="bar"><h1>Partenaires</h1><a class="btn btn--primary" href="{{ route('admin.partners.create') }}">Nouveau partenaire</a></div>
<div class="table-wrap"><table>
<tr><th>Logo</th><th>Nom</th><th>Type</th><th>Ville</th><th>Dîners</th><th>Actif</th><th></th></tr>
@forelse ($partners as $p)
<tr>
<td>@if($p->logoUrl())<img class="logo-thumb" src="{{ $p->logoUrl() }}" alt="">@endif</td>
<td>{{ $p->name }}</td><td>{{ $p->type->label() }}</td><td>{{ $p->city ?: '—' }}</td><td>{{ $p->dinners_count }}</td>
<td><form class="inline" method="POST" action="{{ route('admin.partners.toggle', $p) }}">@csrf @method('PATCH')<button class="btn btn--sm">{{ $p->is_active ? 'Désactiver' : 'Activer' }}</button></form></td>
<td><a class="btn btn--sm" href="{{ route('admin.partners.edit', $p) }}">Modifier</a>
<form class="inline" method="POST" action="{{ route('admin.partners.destroy', $p) }}" onsubmit="return confirm('Supprimer ce partenaire ?')">@csrf @method('DELETE')<button class="btn btn--sm btn--danger">Supprimer</button></form></td>
</tr>
@empty
<tr><td colspan="7">Aucun partenaire.</td></tr>
@endforelse
</table></div>
@endsection
