<!DOCTYPE html>
<html>
<head>
    <title>URL Shortener</title>
</head>
<body>

@if(auth()->check())
    <p>
        Logged in as: {{ auth()->user()->email }}
    </p>

    <nav>
        <a href="/short-urls">All Short URLs</a>

        @can('create', App\Models\ShortUrl::class)
            | <a href="/short-urls/create">Create Short URL</a>
        @endcan

        | <form method="POST" action="/logout" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
          </form>
    </nav>
@endif

<hr>

@yield('content')

</body>
</html>
