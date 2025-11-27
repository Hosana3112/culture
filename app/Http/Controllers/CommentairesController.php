<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use App\Models\Utilisateur;
use App\Models\Contenu;
use Illuminate\Http\Request;

class CommentairesController extends Controller
{
    public function index()
    {
        $commentaires = Commentaire::with(['utilisateur', 'contenu'])->get();
        return view('commentaires.index', compact('commentaires'));
    }

    public function create()
    {
        $utilisateurs = Utilisateur::all();
        $contenus = Contenu::all();
        
        return view('commentaires.create', compact('utilisateurs', 'contenus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'texte' => 'required|string',
            'note' => 'required|integer|min:1|max:5',
            'user_id' => 'required|integer|exists:utilisateurs,id',
            'contenu_id' => 'required|integer|exists:contenus,id'
        ]);

        // Ajouter la date automatiquement
        $data = $request->all();
        $data['date'] = now(); // Date actuelle

        Commentaire::create($data);

        return redirect()->route('commentaires.index')
            ->with('success', 'Commentaire créé avec succès.');
    }

    public function show(Commentaire $commentaire)
    {
        $commentaire->load(['utilisateur', 'contenu']);
        return view('commentaires.show', compact('commentaire'));
    }

    public function edit(Commentaire $commentaire)
    {
        $utilisateurs = Utilisateur::all();
        $contenus = Contenu::all();
        
        return view('commentaires.edit', compact('commentaire', 'utilisateurs', 'contenus'));
    }

    public function update(Request $request, Commentaire $commentaire)
    {
        $request->validate([
            'texte' => 'required|string',
            'note' => 'required|integer|min:1|max:5',
            'user_id' => 'required|integer|exists:utilisateurs,id',
            'contenu_id' => 'required|integer|exists:contenus,id'
        ]);

        $commentaire->update($request->all());

        return redirect()->route('commentaires.index')
            ->with('success', 'Commentaire mis à jour avec succès.');
    }

    public function destroy(Commentaire $commentaire)
    {
        $commentaire->delete();

        return redirect()->route('commentaires.index')
            ->with('success', 'Commentaire supprimé avec succès.');
    }
}