<?php
namespace App\Http\Controllers;

use App\Services\ShortUrlService;
use Illuminate\Http\Request;

class ShortUrlController extends Controller
{
    public function __construct(
        protected ShortUrlService $service
    ) {}

    public function index()
    {
        $urls = $this->service->list(auth()->user());

        return view('short_urls.index', compact('urls'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url'
        ]);

        $this->service->create(auth()->user(), $request->original_url);

        return redirect()->back()->with('success','Created');
    }

    public function resolve($code)
{
    $url = \App\Models\ShortUrl::where('short_code', $code)->firstOrFail();
    $url->increment('hit_count');


    return redirect($url->original_url);
}
}