@extends('layouts.app')

@section('content')
<h1>Create Short URL</h1>

<form method="POST" action="/short-urls">
    @csrf
    <input type="url" name="original_url" placeholder="https://example.com" required>
    <button type="submit">Create</button>
</form>
@endsection
