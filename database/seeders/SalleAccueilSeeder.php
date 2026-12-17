<?php

namespace Database\Seeders;

use App\Models\Salle;
use App\Models\User;
use App\Role;
use Illuminate\Database\Seeder;

class SalleAccueilSeeder extends Seeder {
    /**
     * Salle d'accueil : la salle d'entrée de l'exposition (entree = vrai).
     * C'est elle qui s'ouvre quand on clique sur le portail de l'accueil.
     * Le plan est une image de storage/app/public/images/salles/.
     *
     * @return void
     */
    public function run() {
        // Une seule salle d'entrée : on ne la recrée pas si elle existe déjà
        if (Salle::entree()->exists()) {
            return;
        }

        $salle = new Salle([
            'nom'         => "Salle d'accueil",
            'theme'       => 'Accueil',
            'description' => 'Bienvenue dans la galerie Cuborama ! Cette salle est le point de départ de la visite.',
            'plan_url'    => 'images/salles/salle-1.jpeg',
        ]);
        $salle->entree = true;
        $salle->commissaire_id = User::where('role', Role::COMMISSAIRE->value)->value('id');
        $salle->save();
    }
}
