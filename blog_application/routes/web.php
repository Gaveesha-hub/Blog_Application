<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// ─── Home ─────────────────────────────────────────────────────────
Route::get('/', [PostController::class, 'home'])->name('home');

// ─── Auth Routes ──────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ─── Blog Posts ───────────────────────────────────────────────────
Route::resource('posts', PostController::class);
Route::get('/tags/{tag:slug}', [PostController::class, 'byTag'])->name('posts.by-tag');