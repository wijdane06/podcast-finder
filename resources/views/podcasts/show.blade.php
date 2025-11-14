@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h2 class="text-4xl font-bold text-gray-800 mb-4">{{ $podcast->title }}</h2>
        
        <div class="bg-gray-100 p-6 rounded-lg mb-6">
            <p class="text-gray-700 mb-2">
                <span class="font-bold">Catégorie :</span> 
                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded">
                    {{ $podcast->category }}
                </span>
            </p>
            <p class="text-gray-700 mb-4">
                <span class="font-bold">Animateur :</span> 
                {{ $podcast->host->user->first_name }} {{ $podcast->host->user->last_name }}
            </p>
            <p class="text-gray-700">{{ $podcast->description }}</p>
        </div>

        @if(auth()->check() && (auth()->id() === $podcast->host->user_id || auth()->user()->role === 'admin'))
            <div class="flex gap-2 mb-6">
                <a href="/podcasts/{{ $podcast->id }}/edit" class="bg-yellow-600 text-white px-6 py-2 rounded hover:bg-yellow-700">
                    ✏️ Modifier
                </a>
                <a href="/podcasts/{{ $podcast->id }}/episodes/create" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                    ➕ Ajouter un épisode
                </a>
                <form action="/podcasts/{{ $podcast->id }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded hover:bg-red-700" onclick="return confirm('Êtes-vous sûr ?')">
                        🗑️ Supprimer
                    </button>
                </form>
            </div>
        @endif
    </div>

    <hr class="my-6">

    <h3 class="text-3xl font-bold text-gray-800 mb-4">Épisodes</h3>
    
    @if($podcast->episodes->count() > 0)
        <div class="space-y-4">
            @foreach($podcast->episodes as $episode)
                <div class="bg-white rounded-lg shadow p-6">
                    <h4 class="text-2xl font-bold text-gray-800 mb-2">{{ $episode->title }}</h4>
                    <p class="text-gray-600 mb-4">{{ $episode->description }}</p>
                    
                    @if(auth()->check() && (auth()->id() === $podcast->host->user_id || auth()->user()->role === 'admin'))
                        <div class="flex gap-2">
                            <a href="/episodes/{{ $episode->id }}/edit" class="bg-yellow-600 text-white px-4 py-2 rounded hover:bg-yellow-700 text-sm">
                                Modifier
                            </a>
                            <form action="/episodes/{{ $episode->id }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 text-sm" onclick="return confirm('Êtes-vous sûr ?')">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <p class="text-gray-600 text-lg">Aucun épisode pour le moment.</p>
    @endif

    <div class="mt-6">
        <a href="/podcasts" class="inline-block bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">
            ← Retour
        </a>
    </div>
@endsection