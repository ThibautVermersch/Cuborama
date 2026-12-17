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
            // Exemples affichés sur l'accueil : 2 paysages et 2 constructions de la galerie
            'exemples' => Oeuvre::where('theme', 'Paysages')->inRandomOrder()->take(2)->get()
                ->concat(Oeuvre::where('theme', 'like', 'Construction%')->inRandomOrder()->take(2)->get()),
        ]);
    }
}
