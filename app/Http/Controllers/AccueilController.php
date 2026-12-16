<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use App\Models\Salle;
use Illuminate\View\View;

class AccueilController extends Controller
{
    /**
     * Page d'accueil de la galerie : présentation et lien pour démarrer la visite.
     */
    public function index(): View
    {
        return view('accueil', [
            'title' => 'Accueil',
            'nbSalles' => Salle::count(),
            'nbOeuvres' => Oeuvre::where('valide', true)->count(),
            'visiteOuverte' => Salle::entree()->exists(),
        ]);
    }
}
