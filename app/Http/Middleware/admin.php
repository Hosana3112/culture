<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Admin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->id_role != 1) {
            // Rediriger temporairement vers la page d'accueil principale
            return redirect('/accueil')->with('error', 'Accès non autorisé. Droits administrateur requis.');
            
            // Ou vers le dashboard si vous préférez
            // return redirect()->route('dashboard')->with('error', 'Accès non autorisé.');
        }

        return $next($request);
    }
}