@extends('layouts.admin')
@section('title', 'Utilisateurs')
@section('content')
<div class="bar"><h1>Utilisateurs</h1><a class="btn btn--primary" href="{{ route('admin.users.create') }}">Nouveau compte</a></div>
<div class="table-wrap"><table>
<tr><th>Nom</th><th>E-mail</th><th>Rôle</th><th>Actif</th><th></th></tr>
@foreach ($users as $u)
<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->role->label() }}</td><td>{{ $u->is_active ? 'Oui' : 'Non' }}</td>
<td><a class="btn btn--sm" href="{{ route('admin.users.edit', $u) }}">Modifier</a>
@can('delete', $u)<form class="inline" method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Supprimer ce compte ?')">@csrf @method('DELETE')<button class="btn btn--sm btn--danger">Supprimer</button></form>@endcan</td></tr>
@endforeach
</table></div>
@endsection
