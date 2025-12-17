<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ShortUrlController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $user = auth()->user();

        $shortUrls = ShortUrl::all()->filter(function ($shortUrl) use ($user) {
            return $user->can('view', $shortUrl);
        });

        return view('short_urls.index', compact('shortUrls'));
    }

    public function create()
    {
        $this->authorize('create', ShortUrl::class);

        return view('short_urls.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', ShortUrl::class);

        $request->validate([
            'original_url' => 'required|url',
        ]);

        ShortUrl::create([
            'code' => Str::random(6),
            'original_url' => $request->original_url,
            'company_id' => auth()->user()->company_id,
            'created_by_user_id' => auth()->id(),
        ]);

        return redirect()->route('short-urls.index');
    }
}
