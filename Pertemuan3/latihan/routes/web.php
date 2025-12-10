<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Home route: use PostController to provide posts to the Home view
Route::get('/', [PostController::class, 'home']);



Route::get('/categories', [CategoryController::class, 'index']);
// Route to show posts (uses PostController which passes $posts to the view)
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
// legacy /post route kept for compatibility (optional)
Route::get('/post', [PostController::class, 'index']);


Route::get('/about', function () {
    return view('About');
});

// Route untuk memanggil method di PostController
