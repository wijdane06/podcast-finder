<?php

namespace App\Http\Controllers;

use App\Models\Podcast;
use App\Models\Host;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PodcastController extends Controller
{
    public function index()
    {
        $podcasts = Podcast::all();
        return view('podcasts.index', compact('podcasts'));
    }

    public function show($id)
    {
        $podcast = Podcast::findOrFail($id);
        return view('podcasts.show', compact('podcast'));
    }


    public function create()
    {
        if (Auth::user()->role !== 'host' && Auth::user()->role !== 'admin') {
            return redirect('/podcasts')->with('error', 'Vous n\'êtes pas autorisé');
        }

        return view('podcasts.create');
    }

   
    public function store(Request $request)
    {
        
        if (Auth::user()->role !== 'host' && Auth::user()->role !== 'admin') {
            return redirect('/podcasts')->with('error', 'Vous n\'êtes pas autorisé');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
        ]);

        $host = Host::firstOrCreate(['user_id' => Auth::id()]);

        Podcast::create([
            'host_id' => $host->id,
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
        ]);

        return redirect('/podcasts')->with('success', 'Podcast créé avec succès !');
    }

    public function edit($id)
    {
        $podcast = Podcast::findOrFail($id);

        if (Auth::id() !== $podcast->host->user_id && Auth::user()->role !== 'admin') {
            return redirect('/podcasts')->with('error', 'Vous n\'êtes pas autorisé');
        }

        return view('podcasts.edit', compact('podcast'));
    }

    public function update(Request $request, $id)
    {
        $podcast = Podcast::findOrFail($id);

        if (Auth::id() !== $podcast->host->user_id && Auth::user()->role !== 'admin') {
            return redirect('/podcasts')->with('error', 'Vous n\'êtes pas autorisé');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
        ]);

    
        $podcast->update([
            'title' => $request->title,
            'description' => $request->description,
            'category' => $request->category,
        ]);

        return redirect("/podcasts/{$id}")->with('success', 'Podcast mis à jour !');
    }

    public function destroy($id)
    {
        $podcast = Podcast::findOrFail($id);

        if (Auth::id() !== $podcast->host->user_id && Auth::user()->role !== 'admin') {
            return redirect('/podcasts')->with('error', 'Vous n\'êtes pas autorisé');
        }

        $podcast->delete();
        return redirect('/podcasts')->with('success', 'Podcast supprimé !');
    }
}