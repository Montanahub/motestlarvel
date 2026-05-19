<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personne;

class PersonneController extends Controller
{
    // ENREGISTRER
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
        ]);

        $personne = Personne::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
        ]);

        return response()->json([
            'message' => 'Enregistré',
            'data' => $personne
        ]);
    }

    // LISTER
    public function index()
    {
        return response()->json(
            Personne::all()
        );
    }
}