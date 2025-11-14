<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Podcast Finder</title>
  
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-gray-800 text-white p-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-blue-400">Podcast Finder</a>
            
            <div class="flex gap-4 items-center">
                @if(auth()->check())
                    <a href="/podcasts" class="hover:text-blue-400">Podcasts</a>
                    @if(auth()->user()->role === 'host' || auth()->user()->role === 'admin')
                        <a href="/podcasts/create" class="hover:text-blue-400">Créer un podcast</a>
                    @endif
                    <span class="text-gray-300">{{ auth()->user()->first_name }}</span>
                    <form action="/logout" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="bg-red-600 px-4 py-2 rounded hover:bg-red-700">
                            Déconnexion
                        </button>
                    </form>
                @else
                    <a href="/login" class="hover:text-blue-400">Connexion</a>
                    <a href="/register" class="hover:text-blue-400">Inscription</a>
                @endif
            </div>
        </div>
    </nav>

    <!-- Container principal -->
    <div class="max-w-6xl mx-auto p-6">
        <!-- Messages d'alerte -->
        @if($message = session('success'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ $message }}
            </div>
        @endif

        @if($message = session('error'))
            <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                {{ $message }}
            </div>
        @endif

        <!-- Contenu de la page -->
        @yield('content')
    </div>
</body>
</html>