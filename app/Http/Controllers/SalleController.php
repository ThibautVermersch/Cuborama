<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\View\View;

class SalleController extends Controller
{
    /**
     * Affiche une salle de l'exposition, ses œuvres et les salles suivantes du parcours.
     */
    public function show(Salle $salle): View
    {
        $salle->load([
            'oeuvres' => fn ($query) => $query->where('valide', true)->orderBy('nom'),
            'suivantes',
        ]);

        return view('salles.show', [
            'title' => $salle->nom,
            'salle' => $salle,
        ]);
    }
}
