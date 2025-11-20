<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AnimeController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', [HomeController::class, 'login'])->name('login');
Route::get('/register', [HomeController::class, 'register'])->name('register');
Route::get('/forgot-password', [HomeController::class, 'forgotPassword'])->name('password.request');
Route::post('/forgot-password', function () {
    // Placeholder for password reset email sending
    return back()->with('status', 'Password reset link sent!');
})->name('password.email');
Route::get('/animes', [AnimeController::class, 'index'])->name('animes.index');
Route::get('/animes/create', [AnimeController::class, 'create'])->name('animes.create');
Route::post('/animes', [AnimeController::class, 'store'])->name('animes.store');
Route::delete('/animes/{anime}', [AnimeController::class, 'destroy'])->name('animes.destroy');
