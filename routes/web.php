<?php

use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminPostController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardPostController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public pages
Route::get('/', [PostController::class, 'index'])->name('home');
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/about', [PageController::class, 'about'])->name('about');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'index'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.attempt');
    Route::get('/register', [RegisterController::class, 'index'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard (author + admin)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('dashboard')->name('dashboard.')->group(function () {
        // Harus didaftarkan sebelum resource agar tidak tertangkap {post}
        Route::get('posts/checkSlug', [DashboardPostController::class, 'checkSlug'])
            ->name('posts.checkSlug');

        Route::resource('posts', DashboardPostController::class);
    });

    // Admin only
    Route::middleware('admin')->prefix('dashboard')->name('dashboard.')->group(function () {
        Route::get('categories/checkSlug', [AdminCategoryController::class, 'checkSlug'])
            ->name('categories.checkSlug');

        Route::resource('categories', AdminCategoryController::class)->except('show');

        Route::get('allpost', [AdminPostController::class, 'index'])->name('allposts.index');
        Route::delete('allpost/{post:slug}', [AdminPostController::class, 'destroy'])->name('allposts.destroy');
    });
});
