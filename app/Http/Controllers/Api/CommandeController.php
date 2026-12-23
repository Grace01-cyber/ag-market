<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Commande;
use Illuminate\Http\Request;

class CommandeController extends Controller
{
    public function index()
    {
        return Commande::latest()->get();
    }

    public function store(\Illuminate\Http\Request $request)
{
    $commande = \App\Models\Commande::create($request->validate([
        'nom_client' => 'required',
        'telephone' => 'required',
        'articles' => 'nullable|array',
        'total' => 'required|numeric',
        'statut' => 'nullable'
    ]));
    return response()->json($commande, 201);
     }
         public function update(\Illuminate\Http\Request $request, $id)
    {
        $commande = Commande::findOrFail($id);

        $commande->update($request->validate([
            'statut' => 'required|in:en_attente,confirmee,livree,annulee'
        ]));

        return response()->json($commande);
    }
        public function destroy($id)
    {
        \App\Models\Commande::findOrFail($id)->delete();
        return response()->json(['message' => 'Commande supprimée']);
    }
}