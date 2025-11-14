<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePodcastRequest;
use App\Models\Podcast;
use App\Models\Host;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PodcastController extends Controller
{
    // Lister tous les podcasts
    public function index()
    {
        $podcasts = Podcast::with('host.user')->get();
        
        return response()->json([
            'podcasts' => $podcasts,
        ], 200);
    }

    // Afficher un podcast avec ses épisodes
    public function show($id)
    {
        $podcast = Podcast::with('host.user', 'episodes')->find($id);

        if (!$podcast) {
            return response()->json([
                'message' => 'Podcast non trouvé',
            ], 404);
        }

        return response()->json([
            'podcast' => $podcast,
        ], 200);
    }

    // Créer un podcast
    public function store(StorePodcastRequest $request)
    {
        $user = Auth::user();

        if ($user->role !== 'host' && $user->role !== 'admin') {
            return response()->json([
                'message' => 'Non autorisé',
            ], 403);
        }

        // Créer ou obtenir le profil host
        $host = Host::firstOrCreate(['user_id' => $user->id]);

        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('podcasts', 'public');
        }

        $podcast = Podcast::create([
            'host_id' => $host->id,
            'title' => $data['title'],
            'description' => $data['description'],
            'category' => $data['category'],
            'cover_image' => $data['cover_image'] ?? null,
        ]);

        return response()->json([
            'message' => 'Podcast créé avec succès',
            'podcast' => $podcast,
        ], 201);
    }

    // Modifier un podcast
    public function update(StorePodcastRequest $request, $id)
    {
        $podcast = Podcast::find($id);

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

        if ($request->hasFile('cover_image')) {
            if ($podcast->cover_image) {
                Storage::disk('public')->delete($podcast->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('podcasts', 'public');
        }

        $podcast->update($data);

        return response()->json([
            'message' => 'Podcast mis à jour',
            'podcast' => $podcast,
        ], 200);
    }

    // Supprimer un podcast
    public function destroy($id)
    {
        $podcast = Podcast::find($id);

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

        if ($podcast->cover_image) {
            Storage::disk('public')->delete($podcast->cover_image);
        }

        $podcast->delete();

        return response()->json([
            'message' => 'Podcast supprimé',
        ], 200);
    }
}