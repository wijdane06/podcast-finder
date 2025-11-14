<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEpisodeRequest;
use App\Models\Episode;
use App\Models\Podcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EpisodeController extends Controller
{
    // Lister les épisodes d'un podcast
    public function indexByPodcast($podcast_id)
    {
        $podcast = Podcast::find($podcast_id);

        if (!$podcast) {
            return response()->json([
                'message' => 'Podcast non trouvé',
            ], 404);
        }

        $episodes = $podcast->episodes;

        return response()->json([
            'episodes' => $episodes,
        ], 200);
    }

    // Afficher un épisode
    public function show($id)
    {
        $episode = Episode::with('podcast')->find($id);

        if (!$episode) {
            return response()->json([
                'message' => 'Épisode non trouvé',
            ], 404);
        }

        return response()->json([
            'episode' => $episode,
        ], 200);
    }

    // Créer un épisode
    public function store(StoreEpisodeRequest $request, $podcast_id)
    {
        $podcast = Podcast::find($podcast_id);

        if (!$podcast) {
            return response()->json([
                'message' => 'Podcast non trouvé',
            ], 404);
        }

        $user = Auth::user();
        if ($user->id !== $podcast->host->user_id && $user->role !== 'admin') {
            return response()->json([
                'message' => 'Non autorisé',
            ], 403);
        }

        $data = $request->validated();

        if ($request->hasFile('audio_file')) {
            $data['audio_file'] = $request->file('audio_file')->store('episodes', 'public');
        }

        $episode = Episode::create([
            'podcast_id' => $podcast_id,
            'title' => $data['title'],
            'description' => $data['description'],
            'audio_file' => $data['audio_file'] ?? null,
            'duration' => $data['duration'] ?? null,
        ]);

        return response()->json([
            'message' => 'Épisode créé avec succès',
            'episode' => $episode,
        ], 201);
    }

    // Modifier un épisode
    public function update(StoreEpisodeRequest $request, $id)
    {
        $episode = Episode::find($id);

        if (!$episode) {
            return response()->json([
                'message' => 'Épisode non trouvé',
            ], 404);
        }

        $podcast = $episode->podcast;
        $user = Auth::user();
        if ($user->id !== $podcast->host->user_id && $user->role !== 'admin') {
            return response()->json([
                'message' => 'Non autorisé',
            ], 403);
        }

        $data = $request->validated();

        if ($request->hasFile('audio_file')) {
            if ($episode->audio_file) {
                Storage::disk('public')->delete($episode->audio_file);
            }
            $data['audio_file'] = $request->file('audio_file')->store('episodes', 'public');
        }

        $episode->update($data);

        return response()->json([
            'message' => 'Épisode mis à jour',
            'episode' => $episode,
        ], 200);
    }

    // Supprimer un épisode
    public function destroy($id)
    {
        $episode = Episode::find($id);

        if (!$episode) {
            return response()->json([
                'message' => 'Épisode non trouvé',
            ], 404);
        }

        $podcast = $episode->podcast;
        $user = Auth::user();
        if ($user->id !== $podcast->host->user_id && $user->role !== 'admin') {
            return response()->json([
                'message' => 'Non autorisé',
            ], 403);
        }

        if ($episode->audio_file) {
            Storage::disk('public')->delete($episode->audio_file);
        }

        $episode->delete();

        return response()->json([
            'message' => 'Épisode supprimé',
        ], 200);
    }
}