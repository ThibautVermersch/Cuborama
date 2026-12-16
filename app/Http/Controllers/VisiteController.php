<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\RedirectResponse;

class VisiteController extends Controller
{
    /**
     * Démarre la visite : redirige vers la salle d'entrée de l'exposition
     * (champ entree à vrai), ou vers l'accueil si aucune salle d'entrée n'est définie.
     */
    public function demarrer(): RedirectResponse
    {
        $entree = Salle::entree()->first();

        if (! $entree) {
            return redirect()->route('accueil')
                ->with('erreur', "La visite n'est pas encore ouverte : aucune salle d'entrée n'est définie.");
        }

        return redirect()->route('salles.show', $entree);
    }
}
