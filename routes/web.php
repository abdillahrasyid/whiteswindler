<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

// Public Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/comics/{comic:slug}', [App\Http\Controllers\PublicComicController::class, 'show'])->name('comics.show');
Route::get('/webinars/{webinar:slug}', [App\Http\Controllers\PublicWebinarController::class, 'show'])->name('webinars.show');
Route::get('/articles/{article:slug}', [App\Http\Controllers\PublicArticleController::class, 'show'])->name('articles.show');

// Admin Routes
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('comics', App\Http\Controllers\Admin\ComicController::class);
    Route::resource('webinars', App\Http\Controllers\Admin\WebinarController::class);
    Route::resource('articles', App\Http\Controllers\Admin\ArticleController::class);
});

// Profile Routes (Breeze Default)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
