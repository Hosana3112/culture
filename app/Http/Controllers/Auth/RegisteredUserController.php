<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use App\Models\Role; // AJOUT
use App\Models\Langue; // AJOUT
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // AJOUT : Récupérer les rôles et langues depuis la base
        $langues = Langue::all();
        
        return view('auth.register', compact('langues'));
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:utilisateurs,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'sexe' => ['required', 'in:M,F'],
            'date_naissance' => ['required', 'date', 'before:-18 years'], // AJOUT : validation âge minimum
            'langue_id' => ['required', 'exists:langues,id'], // AJOUT : validation langue
        ], [
            // AJOUT : Messages d'erreur personnalisés
            'date_naissance.before' => 'Vous devez avoir au moins 18 ans pour vous inscrire.',
            'langue_id.required' => 'Quelle langue préferez-vous ?',
        ]);

        $utilisateur = Utilisateur::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'email' => $request->email,
            'mot_de_passe' => Hash::make($request->password),
            'sexe' => $request->sexe,
            'date_naissance' => $request->date_naissance,
            'date_inscription' => now(),
            'statut' => 'actif',
            'langue_id' => $request->langue_id, // MODIFICATION : depuis le formulaire
        ]);

        event(new Registered($utilisateur));

        Auth::login($utilisateur);

        return redirect(route('dashboard', absolute: false))
            ->with('success', 'Inscription réussie ! Bienvenue ' . $utilisateur->prenom . ' !');
    }
}