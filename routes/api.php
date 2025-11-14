<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PodcastController;
use App\Http\Controllers\Api\EpisodeController;
use App\Http\Controllers\Api\HostController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\SearchController;

// Routes d'authentification (publiques)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

// Routes PUBLIQUES (pas besoin de token)
Route::get('/podcasts', [PodcastController::class, 'index']);
Route::get('/podcasts/{id}', [PodcastController::class, 'show']);
Route::get('/podcasts/{podcast_id}/episodes', [EpisodeController::class, 'indexByPodcast']);
Route::get('/episodes/{id}', [EpisodeController::class, 'show']);
Route::get('/hosts', [HostController::class, 'index']);
Route::get('/hosts/{id}', [HostController::class, 'show']);
Route::get('/search/podcasts', [SearchController::class, 'searchPodcasts']);
Route::get('/search/episodes', [SearchController::class, 'searchEpisodes']);

// Routes qui nécessitent l'authentification
Route::middleware('auth:sanctum')->group(function () {
    // Déconnexion
    Route::post('/logout', [AuthController::class, 'logout']);

    // Podcasts (création, modification, suppression)
    Route::post('/podcasts', [PodcastController::class, 'store']);
    Route::put('/podcasts/{id}', [PodcastController::class, 'update']);
    Route::delete('/podcasts/{id}', [PodcastController::class, 'destroy']);

    // Épisodes (création, modification, suppression)
    Route::post('/podcasts/{podcast_id}/episodes', [EpisodeController::class, 'store']);
    Route::put('/episodes/{id}', [EpisodeController::class, 'update']);
    Route::delete('/episodes/{id}', [EpisodeController::class, 'destroy']);

    // Hosts (Admin seulement)
    Route::post('/hosts', [HostController::class, 'store']);
    Route::put('/hosts/{id}', [HostController::class, 'update']);
    Route::delete('/hosts/{id}', [HostController::class, 'destroy']);

    // Utilisateurs (Admin seulement)
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::put('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
});