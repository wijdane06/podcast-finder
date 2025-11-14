@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-lg">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Ajouter un Épisode</h2>
        <p class="text-gray-600 mb-6">À : <span class="font-bold text-gray-800">{{ $podcast->title }}</span></p>
        
        <form action="/podcasts/{{ $podcast->id }}/episodes" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-bold mb-2">Titre de l'épisode</label>
                <input 
                    type="text" 
                    id="title" 
                    name="title" 
                    value="{{ old('title') }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500"
                    required
                >
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="description" class="block text-gray-700 font-bold mb-2">Description</label>
                <textarea 
                    id="description" 
                    name="description" 
                    class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500 min-h-32"
                    required
                >{{ old('description') }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded hover:bg-blue-700">
                Créer l'épisode
            </button>
        </form>
    </div>
@endsection