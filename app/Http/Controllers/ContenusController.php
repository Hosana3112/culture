<?php

namespace App\Http\Controllers;

use App\Models\Contenu;
use App\Models\TypeContenue;
use App\Models\Utilisateur;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ContenusController extends Controller
{
    public function index()
    {
         $user = Auth::user();
          if ($user->role_id == 2) { // 2 = Modérateur
        // Optionnel : filtrer seulement certains contenus pour les modérateurs
        $contenus = Contenu::where('statut', '!=', 'Validé')->get();
        } else {
          $contenus = Contenu::all();
      }
    
        return view('contenus.index', compact('contenus'));
       
    }

    public function create()
    {
        $typecontenus = \App\Models\TypeContenue::all();
        $utilisateurs = \App\Models\Utilisateur::all();
        $regions = \App\Models\Region::all();

        return view('contenus.create', compact('typecontenus', 'utilisateurs', 'regions'));
    }

    public function store(Request $request)
    {
        $request->validate(['titre' => 'required|string|max:255',
            'texte' => 'required|string',
            'statut' => 'required|string|max:255',
            'parent_id' => 'nullable|integer|exists:contenus,id',
            'date_validation' => 'nullable|date',
            'type_contenu_id' => 'required|integer|exists:type_contenues,id',
            'auteur_id' => 'required|integer|exists:utilisateurs,id',
            'region_id' => 'required|integer|exists:regions,id',
            'moderateur_id' => 'nullable|integer|exists:utilisateurs,id']);

        Contenu::create($request->all());

        return redirect()->route('contenus.index')
            ->with('success', 'Contenu créé avec succès.');
    }

    public function show(Contenu $contenu)
    {
        return view('contenus.show', compact('contenu'));
    }

    public function edit(Contenu $contenu)
    {
        return view('contenus.edit', compact('contenu'));
    }

    public function update(Request $request, Contenu $contenu)
    {
        $request->validate(['titre' => 'required|string|max:255',
            'texte' => 'required|string',
            'statut' => 'required|string|max:255',
            'parent_id' => 'nullable|integer|exists:contenus,id',
            'date_validation' => 'nullable|date',
            'type_contenu_id' => 'required|integer|exists:type_contenues,id',
            'auteur_id' => 'required|integer|exists:utilisateurs,id',
            'region_id' => 'required|integer|exists:regions,id',
            'moderateur_id' => 'nullable|integer|exists:utilisateurs,id']);

        $contenu->update($request->all());

        return redirect()->route('contenus.index')
            ->with('success', 'Contenu mis à jour avec succès.');
    }

    public function destroy(Contenu $contenu)
    {
        $contenu->delete();

        return redirect()->route('contenus.index')
            ->with('success', 'Contenu supprimé avec succès.');
    }

    /**
     * Valider un contenu (accessible seulement aux administrateurs et modérateurs)
     */
    public function valider(Contenu $contenu)
    {
        // Vérifier si l'utilisateur est administrateur ou modérateur par ID
        $user = Auth::user();
    
        // 1 = Admin, 2 = Modérateur
        if (!$user || !in_array($user->role_id, [1, 2])) {
            return redirect()->route('contenus.show', $contenu)
                ->with('error', 'Vous n\'avez pas les permissions pour valider ce contenu.');
        }

        // Mettre à jour le statut et enregistrer le modérateur
        $contenu->update([
            'statut' => 'Validé',
            'moderateur_id' => $user->id,
            'date_validation' => now()
        ]);

        return redirect()->route('contenus.show', $contenu)
            ->with('success', 'Contenu validé avec succès.');
    }
}