<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $featuredPosts = Cache::remember(
            'featuredPosts',
            Carbon::now()->addDay(),
            fn() => Post::with('categories')->featured()->take(3)->get());

        $latestPosts = Post::with('categories')->latest()->take(9)->get();
        return view('home', [
            'featuredPosts' => $featuredPosts,
            'latestPosts' => $latestPosts
        ]);
    }
}
