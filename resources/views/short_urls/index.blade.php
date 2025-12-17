@extends('layouts.app')

@section('content')
<h1>Short URLs</h1>

<ul>
@forelse ($shortUrls as $url)
    <li>
        <a href="/s/{{ $url->code }}">{{ $url->code }}</a>
        → {{ $url->original_url }}
    </li>
@empty
    <li>No URLs available</li>
@endforelse
</ul>
@endsection
