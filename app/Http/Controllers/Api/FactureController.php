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
     * Créer une facture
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

        // Calcul des totaux
        $total_ht = collect($data['lignes'])->sum(fn($l) => $l['quantite'] * $l['prix_unitaire_ht']);
        $total_tva = collect($data['lignes'])->sum(fn($l) => $l['quantite'] * $l['prix_unitaire_ht'] * ($l['taux_tva'] / 100));
        $total_ttc = $total_ht + $total_tva;

        // Création facture
        $facture = Facture::create([
            'client_id' => $data['client_id'],
            'date' => $data['date'],
            'total_ht' => $total_ht,
            'total_tva' => $total_tva,
            'total_ttc' => $total_ttc,
        ]);

        // Création lignes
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
