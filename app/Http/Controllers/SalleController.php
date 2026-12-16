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
        return $this->show(Salle::entree()->firstOrFail());
    }

    /**
     * Une salle quelconque : GET /salles/{salle}
     * Laravel retrouve la salle grâce à son id (404 si elle n'existe pas).
     */
    public function show(Salle $salle): View
    {
        $salle->load(['oeuvres', 'suivantes']);

        return view('salles.show', [
            'title' => $salle->nom,
            'salle' => $salle,
        ]);
    }
}
