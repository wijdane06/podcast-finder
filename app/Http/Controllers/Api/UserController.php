<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Lister tous les utilisateurs (Admin)
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            return response()->json([
                'message' => 'Non autorisé',
            ], 403);
        }

        $users = User::all();

        return response()->json([
            'users' => $users,
        ], 200);
    }

    // Créer un utilisateur (Admin)
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            return response()->json([
                'message' => 'Non autorisé',
            ], 403);
        }

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:user,host,admin',
        ]);

        $newUser = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return response()->json([
            'message' => 'Utilisateur créé avec succès',
            'user' => $newUser,
        ], 201);
    }

    // Modifier un utilisateur (Admin)
    public function update(Request $request, $id)
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            return response()->json([
                'message' => 'Non autorisé',
            ], 403);
        }

        $updateUser = User::find($id);

        if (!$updateUser) {
            return response()->json([
                'message' => 'Utilisateur non trouvé',
            ], 404);
        }

        $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:users,email,' . $id,
            'role' => 'nullable|in:user,host,admin',
        ]);

        $updateUser->update($request->only(['first_name', 'last_name', 'email', 'role']));

        return response()->json([
            'message' => 'Utilisateur mis à jour',
            'user' => $updateUser,
        ], 200);
    }

    // Supprimer un utilisateur (Admin)
    public function destroy($id)
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            return response()->json([
                'message' => 'Non autorisé',
            ], 403);
        }

        $deleteUser = User::find($id);

        if (!$deleteUser) {
            return response()->json([
                'message' => 'Utilisateur non trouvé',
            ], 404);
        }

        $deleteUser->delete();

        return response()->json([
            'message' => 'Utilisateur supprimé',
        ], 200);
    }
}