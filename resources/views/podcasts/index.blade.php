@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <h2 class="text-4xl font-bold text-gray-800 mb-4">Tous les Podcasts</h2>
        
        @if(auth()->check() && (auth()->user()->role === 'host' || auth()->user()->role === 'admin'))
            <a href="/podcasts/create" class="inline-block bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                ➕ Créer un podcast
            </a>
        @endif
    </div>

    @if($podcasts->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($podcasts as $podcast)
                <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition">
                    <h3 class="text-2xl font-bold text-gray-800 mb-2">{{ $podcast->title }}</h3>
                    <p class="text-gray-600 mb-2">
                        <span class="font-bold">Catégorie :</span> 
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded text-sm">
                            {{ $podcast->category }}
                        </span>
                    </p>
                    <p class="text-gray-600 mb-4">
                        <span class="font-bold">Animateur :</span> 
                        {{ $podcast->host->user->first_name }} {{ $podcast->host->user->last_name }}
                    </p>
                    <p class="text-gray-600 mb-4">{{ substr($podcast->description, 0, 100) }}...</p>
                    <a href="/podcasts/{{ $podcast->id }}" class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Voir détails
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <p class="text-gray-600 text-xl">Aucun podcast pour le moment.</p>
        </div>
    @endif
@endsection