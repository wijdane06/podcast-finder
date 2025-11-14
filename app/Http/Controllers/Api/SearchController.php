<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Podcast;
use App\Models\Episode;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    // Rechercher des podcasts
    public function searchPodcasts(Request $request)
    {
        $query = $request->input('q');
        $category = $request->input('category');
        $host = $request->input('host');

        $podcasts = Podcast::query();

        if ($query) {
            $podcasts->where('title', 'like', '%' . $query . '%')
                     ->orWhere('description', 'like', '%' . $query . '%');
        }

        if ($category) {
            $podcasts->where('category', 'like', '%' . $category . '%');
        }

        if ($host) {
            $podcasts->whereHas('host.user', function ($q) use ($host) {
                $q->where('first_name', 'like', '%' . $host . '%')
                  ->orWhere('last_name', 'like', '%' . $host . '%');
            });
        }

        $podcasts = $podcasts->with('host.user')->get();

        return response()->json([
            'podcasts' => $podcasts,
        ], 200);
    }

    // Rechercher des épisodes
    public function searchEpisodes(Request $request)
    {
        $query = $request->input('q');
        $podcast = $request->input('podcast');
        $date = $request->input('date');

        $episodes = Episode::query();

        if ($query) {
            $episodes->where('title', 'like', '%' . $query . '%')
                     ->orWhere('description', 'like', '%' . $query . '%');
        }

        if ($podcast) {
            $episodes->whereHas('podcast', function ($q) use ($podcast) {
                $q->where('title', 'like', '%' . $podcast . '%');
            });
        }

        if ($date) {
            $episodes->whereDate('created_at', $date);
        }

        $episodes = $episodes->with('podcast')->get();

        return response()->json([
            'episodes' => $episodes,
        ], 200);
    }
}