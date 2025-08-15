<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use App\Models\LigneFacture;
use App\Models\User;
use Illuminate\Http\Request;

class FactureController extends Controller
{
    /**
     * Lister toutes les factures
     */
    public function index()
    {
        return response()->json(Facture::with('client', 'lignes')->get());
    }

    /**
     * @OA\Post(
     *     path="/api/factures",
     *     summary="Créer une facture avec lignes",
     *     tags={"Factures"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             type="object",
     *             @OA\Property(property="client_id", type="integer"),
     *             @OA\Property(property="date", type="string", format="date"),
     *             @OA\Property(
     *                 property="lignes",
     *                 type="array",
     *                 @OA\Items(
     *                     type="object",
     *                     @OA\Property(property="description", type="string"),
     *                     @OA\Property(property="quantite", type="integer"),
     *                     @OA\Property(property="prix_unitaire_ht", type="number", format="float"),
     *                     @OA\Property(property="taux_tva", type="number", format="float")
     *                 )
     *             )
     *         )
     *     ),
     *     @OA\Response(response=201, description="Facture créée avec succès")
     * )
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'client_id' => 'required|exists:users,id',
            'date' => 'required|date',
            'lignes' => 'required|array|min:1',
            'lignes.*.description' => 'required|string',
            'lignes.*.quantite' => 'required|integer|min:1',
            'lignes.*.prix_unitaire_ht' => 'required|numeric|min:0',
            'lignes.*.taux_tva' => 'required|in:0,5.5,10,20',
        ]);

        $total_ht = collect($data['lignes'])->sum(fn($l) => $l['quantite'] * $l['prix_unitaire_ht']);
        $total_tva = collect($data['lignes'])->sum(fn($l) => $l['quantite'] * $l['prix_unitaire_ht'] * ($l['taux_tva'] / 100));
        $total_ttc = $total_ht + $total_tva;

        $facture = Facture::create([
            'client_id' => $data['client_id'],
            'date' => $data['date'],
            'total_ht' => $total_ht,
            'total_tva' => $total_tva,
            'total_ttc' => $total_ttc,
        ]);

        foreach ($data['lignes'] as $ligne) {
            LigneFacture::create([
                'facture_id' => $facture->id,
                'description' => $ligne['description'],
                'quantite' => $ligne['quantite'],
                'prix_unitaire_ht' => $ligne['prix_unitaire_ht'],
                'taux_tva' => $ligne['taux_tva'],
            ]);
        }

        return response()->json($facture->load('lignes'), 201);
    }

    /**
     * Exporter une facture en JSON complet
     */
    public function exportJson($id)
    {
        $facture = Facture::with(['client', 'lignes'])->findOrFail($id);
        return response()->json($facture);
    }
}
