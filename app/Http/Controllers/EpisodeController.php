<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\Podcast;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EpisodeController extends Controller
{
    
    public function create($podcast_id)
    {
        $podcast = Podcast::findOrFail($podcast_id);

        if (Auth::id() !== $podcast->host->user_id && Auth::user()->role !== 'admin') {
            return redirect('/podcasts')->with('error', 'Vous n\'êtes pas autorisé');
        }

        return view('episodes.create', compact('podcast'));
    }

    public function store(Request $request, $podcast_id)
    {
        $podcast = Podcast::findOrFail($podcast_id);

        if (Auth::id() !== $podcast->host->user_id && Auth::user()->role !== 'admin') {
            return redirect('/podcasts')->with('error', 'Vous n\'êtes pas autorisé');
        }

       
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

       
        Episode::create([
            'podcast_id' => $podcast_id,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect("/podcasts/{$podcast_id}")->with('success', 'Épisode créé !');
    }

    public function edit($id)
    {
        $episode = Episode::findOrFail($id);
        $podcast = $episode->podcast;

       
        if (Auth::id() !== $podcast->host->user_id && Auth::user()->role !== 'admin') {
            return redirect('/podcasts')->with('error', 'Vous n\'êtes pas autorisé');
        }

        return view('episodes.edit', compact('episode', 'podcast'));
    }

   
    public function update(Request $request, $id)
    {
        $episode = Episode::findOrFail($id);
        $podcast = $episode->podcast;

       
        if (Auth::id() !== $podcast->host->user_id && Auth::user()->role !== 'admin') {
            return redirect('/podcasts')->with('error', 'Vous n\'êtes pas autorisé');
        }

 
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $episode->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect("/podcasts/{$podcast->id}")->with('success', 'Épisode mis à jour !');
    }

  
    public function destroy($id)
    {
        $episode = Episode::findOrFail($id);
        $podcast = $episode->podcast;

        
        if (Auth::id() !== $podcast->host->user_id && Auth::user()->role !== 'admin') {
            return redirect('/podcasts')->with('error', 'Vous n\'êtes pas autorisé');
        }

        $episode->delete();
        return redirect("/podcasts/{$podcast->id}")->with('success', 'Épisode supprimé !');
    }
}