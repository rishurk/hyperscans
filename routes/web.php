<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ComicController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\MangaController;
use App\Http\Controllers\Admin\ChapterController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [ComicController::class, 'index'])->name('home');
Route::get('/comics', [ComicController::class, 'directory'])->name('comics.index');
Route::get('/latest', [ComicController::class, 'latestUpdates'])->name('latest.index');
Route::get('/genres', [ComicController::class, 'genres'])->name('genres.index');
Route::get('/comics/{slug}', [ComicController::class, 'show'])->name('comics.show');
Route::get('/reader/{slug}', [ReaderController::class, 'show'])->name('reader.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::resource('mangas', MangaController::class);
    Route::resource('chapters', ChapterController::class)->only(['index', 'create', 'store', 'destroy', 'show']);
});

require __DIR__.'/auth.php';
