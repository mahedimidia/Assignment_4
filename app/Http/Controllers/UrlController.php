<?php

namespace App\Http\Controllers;

use App\Models\Url;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class UrlController extends Controller
{
    // Get all URLs of logged-in user
    public function index()
    {
        $urls = Url::where('user_id', Auth::id())->get();
        return response()->json($urls);
    }

    // Shorten a URL
    public function store(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url'
        ]);

        $shortCode = Str::random(6);

        $url = Url::create([
            'user_id'      => Auth::id(),
            'original_url' => $request->original_url,
            'short_code'   => $shortCode,
        ]);

        return response()->json([
            'original_url'  => $url->original_url,
            'shortened_url' => url($shortCode),
        ]);
    }

    // Redirect short code → original URL
    public function redirect($short_code)
    {
        $url = Url::where('short_code', $short_code)->firstOrFail();
        $url->increment('visits');
        return redirect()->away($url->original_url);
    }
}
