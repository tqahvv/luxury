<?php

use App\Http\Controllers\Client\AuthController;
use App\Http\Controllers\Client\HomeController;
use App\Http\Controllers\Client\PostController;
use App\Http\Controllers\Client\ProductController;
use App\Http\Controllers\Client\ReviewController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('post-register');

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('post-login');
});

Route::middleware('auth.custom')->group(function () {
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/review/{product}', [ReviewController::class, 'index']);
    Route::post('/review', [ReviewController::class, 'createReview']);
});
Route::get('/products', [ProductController::class, 'index'])->name('product');
Route::get('/product/grid', [ProductController::class, 'grid'])->name('product.grid');
Route::get('/product/{slug}', [ProductController::class, 'detail'])->name('product.detail');



Route::get('/post/{id}', [PostController::class, 'detail'])->name('post.detail');

require __DIR__ . '/admin.php';
