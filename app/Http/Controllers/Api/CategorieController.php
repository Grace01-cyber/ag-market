<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        return Categorie::with('produits')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string',
        ]);
        return Categorie::create($data);
    }

    public function show(Categorie $categorie)
    {
        return $categorie->load('produits');
    }

    public function update(Request $request, Categorie $categorie)
    {
        $categorie->update($request->all());
        return $categorie;
    }

    public function destroy(Categorie $categorie)
    {
        $categorie->delete();
        return response()->json(['message' => 'Categorie supprimee']);
    }
}