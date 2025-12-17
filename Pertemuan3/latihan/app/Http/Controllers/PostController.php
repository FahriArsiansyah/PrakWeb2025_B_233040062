<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    public function home()
    {
        $posts = Post::latest()->take(6)->get();
        return view('Home', compact('posts'));
    }
}