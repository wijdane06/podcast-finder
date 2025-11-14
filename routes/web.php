<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PodcastController;
use App\Http\Controllers\EpisodeController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/podcasts', [PodcastController::class, 'index'])->name('podcasts.index');
Route::get('/podcasts/{id}', [PodcastController::class, 'show'])->name('podcasts.show');


Route::middleware('auth')->group(function () {
    Route::get('/podcasts/create', [PodcastController::class, 'create'])->name('podcasts.create');
    Route::post('/podcasts', [PodcastController::class, 'store'])->name('podcasts.store');
    Route::get('/podcasts/{id}/edit', [PodcastController::class, 'edit'])->name('podcasts.edit');
    Route::put('/podcasts/{id}', [PodcastController::class, 'update'])->name('podcasts.update');
    Route::delete('/podcasts/{id}', [PodcastController::class, 'destroy'])->name('podcasts.destroy');
});


Route::middleware('auth')->group(function () {
    Route::get('/podcasts/{podcast_id}/episodes/create', [EpisodeController::class, 'create'])->name('episodes.create');
    Route::post('/podcasts/{podcast_id}/episodes', [EpisodeController::class, 'store'])->name('episodes.store');
    Route::get('/episodes/{id}/edit', [EpisodeController::class, 'edit'])->name('episodes.edit');
    Route::put('/episodes/{id}', [EpisodeController::class, 'update'])->name('episodes.update');
    Route::delete('/episodes/{id}', [EpisodeController::class, 'destroy'])->name('episodes.destroy');
});