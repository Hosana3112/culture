<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use App\Models\Langue;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class UtilisateursController extends Controller
{
    public function index()
    {
        $utilisateurs = Utilisateur::with(['langue', 'role'])->get();
        return view('utilisateurs.index', compact('utilisateurs'));
    }

    public function create()
    {
       $langues = \App\Models\Langue::all();
       $roles = \App\Models\Role::all();
    
       return view('utilisateurs.create', compact('langues', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs',
            'mot_de_passe' => 'required|string|min:6',
            'sexe' => 'required|in:M,F',
            'date_naissance' => 'required|date',
            'statut' => 'nullable|string|max:255',
            'photo' => 'nullable|string|max:255',
            'langue_id' => 'required|integer|exists:langues,id',
            'role_id' => 'required|integer|exists:roles,id'
        ]);

        // Ajouter la date d'inscription automatiquement
        $data = $request->all();
        $data['date_inscription'] = Carbon::now();

        Utilisateur::create($data);

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function show(Utilisateur $utilisateur)
    {
        $utilisateur->load(['langue', 'role']);
        return view('utilisateurs.show', compact('utilisateur'));
    }

    public function edit(Utilisateur $utilisateur)
    {
        $langues = Langue::all();
        $roles = Role::all();
        
        return view('utilisateurs.edit', compact('utilisateur', 'langues', 'roles'));
    }

    public function update(Request $request, Utilisateur $utilisateur)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:utilisateurs,email,' . $utilisateur->id,
            'mot_de_passe' => 'sometimes|string|min:6',
            'sexe' => 'required|in:M,F',
            'date_naissance' => 'required|date',
            'statut' => 'nullable|string|max:255',
            'photo' => 'nullable|string|max:255',
            'langue_id' => 'required|integer|exists:langues,id',
            'role_id' => 'required|integer|exists:roles,id'
        ]);

        // Si le mot de passe n'est pas modifié, on le retire des données
        $data = $request->all();
        if (empty($data['mot_de_passe'])) {
            unset($data['mot_de_passe']);
        }

        $utilisateur->update($data);

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(Utilisateur $utilisateur)
    {
        $utilisateur->delete();

        return redirect()->route('utilisateurs.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }
}