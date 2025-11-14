<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Host;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HostController extends Controller
{
    // Lister tous les hosts
    public function index()
    {
        $hosts = Host::with('user', 'podcasts')->get();

        return response()->json([
            'hosts' => $hosts,
        ], 200);
    }

    // Afficher un host avec ses podcasts
    public function show($id)
    {
        $host = Host::with('user', 'podcasts')->find($id);

        if (!$host) {
            return response()->json([
                'message' => 'Animateur non trouvé',
            ], 404);
        }

        return response()->json([
            'host' => $host,
        ], 200);
    }

    // Créer un host (Admin seulement)
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            return response()->json([
                'message' => 'Non autorisé',
            ], 403);
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'bio' => 'nullable|string',
        ]);

        $host = Host::create([
            'user_id' => $request->user_id,
            'bio' => $request->bio,
        ]);

        return response()->json([
            'message' => 'Animateur créé avec succès',
            'host' => $host,
        ], 201);
    }

    // Modifier un host (Admin seulement)
    public function update(Request $request, $id)
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            return response()->json([
                'message' => 'Non autorisé',
            ], 403);
        }

        $host = Host::find($id);

        if (!$host) {
            return response()->json([
                'message' => 'Animateur non trouvé',
            ], 404);
        }

        $request->validate([
            'bio' => 'nullable|string',
        ]);

        $host->update([
            'bio' => $request->bio,
        ]);

        return response()->json([
            'message' => 'Animateur mis à jour',
            'host' => $host,
        ], 200);
    }

    // Supprimer un host (Admin seulement)
    public function destroy($id)
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            return response()->json([
                'message' => 'Non autorisé',
            ], 403);
        }

        $host = Host::find($id);

        if (!$host) {
            return response()->json([
                'message' => 'Animateur non trouvé',
            ], 404);
        }

        $host->delete();

        return response()->json([
            'message' => 'Animateur supprimé',
        ], 200);
    }
}