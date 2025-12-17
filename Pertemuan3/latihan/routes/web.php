<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardCategoryController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardPostController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (BISA DIAKSES SEMUA ORANG)
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [PostController::class, 'home'])->name('home');

// Posts
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/post', [PostController::class, 'index']); // legacy (opsional)

// Categories
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

// About
Route::get('/about', function () {
    return view('About');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (HANYA UNTUK BELUM LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (HANYA UNTUK SUDAH LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // DASHBOARD POSTS (RESOURCE)
    Route::resource(
        '/dashboard/posts',
        DashboardPostController::class
    )->names('dashboard');

    // DASHBOARD CATEGORIES (RESOURCE)
    Route::resource(
        '/dashboard/categories',
        DashboardCategoryController::class
    )->names('dashboard.categories');

    // LOGOUT
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');
});

