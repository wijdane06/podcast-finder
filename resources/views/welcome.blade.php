@extends('layouts.app')

@section('content')
    <div class="text-center py-16">
        <h1 class="text-5xl font-bold text-gray-800 mb-4">Bienvenue sur Podcast Finder</h1>
        <p class="text-xl text-gray-600 mb-8">Découvrez et écoutez vos podcasts préférés !</p>
        
        @if(auth()->check())
            <a href="/podcasts" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                Voir tous les podcasts
            </a>
        @else
            <div class="flex gap-4 justify-center">
                <a href="/login" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                    Se connecter
                </a>
                <a href="/register" class="inline-block bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700">
                    S'inscrire
                </a>
            </div>
        @endif
    </div>
@endsection