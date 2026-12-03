@extends('mail.layout')
@section('content')
<h1 style="color: #0E1260; font-size: 20px">{{ $heading }}</h1>
@foreach ($lines as $line)
<p style="margin: 4px 0">{{ $line }}</p>
@endforeach
@if ($url)
<p><a href="{{ $url }}" style="color: #E5262D">{{ $urlLabel }}</a></p>
@endif
@endsection