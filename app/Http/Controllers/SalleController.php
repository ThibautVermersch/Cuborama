<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\View\View;

class SalleController extends Controller
{
    /**
     * Salle d'entrée : GET /salles
     * C'est la salle marquée entree = true.
     */
    public function entree(): View
    {
        $salle = Salle::where('entree', true)
            ->with(['oeuvres', 'suivantes'])
            ->firstOrFail();

        return $this->afficher($salle);
    }

    /**
     * Vue commune à toutes les salles (show() l'utilisera plus tard).
     */
    private function afficher(Salle $salle): View
    {
        return view('salles.show', [
            'title' => $salle->nom,
            'salle' => $salle,
        ]);
    }
}