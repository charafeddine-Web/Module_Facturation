<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User; // si tu utilises users comme clients
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/clients",
     *     summary="Lister tous les clients",
     *     tags={"Clients"},
     *     @OA\Response(
     *         response=200,
     *         description="Liste des clients",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/User"))
     *     )
     * )
     */
    public function index()
    {
        return response()->json(User::where('role', 'client')->get());
    }

    /**
     * Créer un client
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'siret' => 'required|string|max:255',
            'date_creation' => 'required|date',
        ]);

        $data['password'] = bcrypt('password123'); // mot de passe par défaut
        $data['role'] = 'client';

        $client = User::create($data);

        return response()->json($client, 201);
    }

    /**
     * Afficher un client par ID
     */
    public function show($id)
    {
        $client = User::where('role', 'client')->findOrFail($id);
        return response()->json($client);
    }
}
