@extends('layouts.admin')
@section('title', 'FAQ')
@section('content')
<div class="bar"><h1>Questions fréquentes</h1><a class="btn btn--primary" href="{{ route('admin.faqs.create') }}">Nouvelle question</a></div>
<div class="table-wrap"><table>
<tr><th>Ordre</th><th>Question</th><th>Visible</th><th></th></tr>
@forelse ($faqs as $faq)
<tr><td>{{ $faq->sort_order }}</td><td>{{ $faq->question }}</td><td>{{ $faq->is_visible ? 'Oui' : 'Non' }}</td>
<td><a class="btn btn--sm" href="{{ route('admin.faqs.edit', $faq) }}">Modifier</a>
<form class="inline" method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" onsubmit="return confirm('Supprimer cette question ?')">@csrf @method('DELETE')<button class="btn btn--sm btn--danger">Supprimer</button></form></td></tr>
@empty
<tr><td colspan="4">Aucune question.</td></tr>
@endforelse
</table></div>
@endsection
