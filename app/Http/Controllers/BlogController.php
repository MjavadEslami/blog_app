<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        return view('blogs.index', [
            'categories' => Category::whereHas('posts')->take(10)->get()
        ]);
    }


    public function show(Post $post)
    {
        return view('blogs.show', [
            'post' => $post
        ]);
    }
}
