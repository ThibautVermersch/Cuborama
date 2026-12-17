<?php

namespace Database\Seeders;

use App\Models\Oeuvre;
use App\Models\Salle;
use Illuminate\Database\Seeder;

/**
 * Les trois salles prévues pour l'exposition, chacune dans sa dimension :
 *   salle d'entrée (Aether)  →  Paysages (Nether)  →  Constructions (End)
 *
 * - Sur une base vide, Paysages et Constructions sont créées en premier : ce sont les salles n°1 et n°2
 *   (/salles/1 et /salles/2) ; la salle d'entrée, ouverte par /salles, vient ensuite.
 * - La salle d'entrée est celle qui existe déjà ; s'il n'y en a pas, c'est la « Salle d'accueil »
 *   de SalleAccueilSeeder. Elle passe dans l'Aether.
 * - Paysages et Constructions sont retrouvées par leur nom : relancer le seeder ne crée pas de doublons.
 * - Le parcours est ajouté sans supprimer les liens qui existent déjà.
 * - Les œuvres qui ne sont dans aucune salle rejoignent celle de leur thème
 *   (« Paysages » → salle Paysages, « Construction » → salle Constructions).
 *
 * Appelé par DatabaseSeeder et par la migration add_dimension_to_salles (pour le serveur).
 */
class SallesDimensionsSeeder extends Seeder
{
    public function run(): void
    {
        $paysages = $this->salle('Paysages', 'Paysages',
            '<p>Des paysages à couper le souffle, construits bloc par bloc.</p>', 'images/salles/salle-2.jpeg');
        $paysages->dimension = 'nether';
        $paysages->save();

        $constructions = $this->salle('Constructions', 'Constructions',
            '<p>Des constructions démesurées : châteaux, villes et monuments.</p>', 'images/salles/salle-3.jpeg');
        $constructions->dimension = 'end';
        $constructions->save();

        if (! Salle::entree()->exists()) {
            (new SalleAccueilSeeder())->run();   // appel direct : marche aussi depuis la migration
        }
        $entree = Salle::entree()->first();
        $entree->dimension = 'aether';
        $entree->save();

        // Une seule salle d'entrée
        Salle::where('id', '!=', $entree->id)->update(['entree' => false]);
        $entree->entree = true;
        $entree->save();

        // Parcours : entrée → Paysages → Constructions
        $entree->suivantes()->syncWithoutDetaching([$paysages->id]);
        $paysages->suivantes()->syncWithoutDetaching([$constructions->id]);

        // Les œuvres sans salle rejoignent la salle de leur thème
        // (dans le Nether et l'End, chaque œuvre a son île : pas besoin de coordonnées)
        Oeuvre::whereNull('salle_id')->where('theme', 'Paysages')->update(['salle_id' => $paysages->id]);
        Oeuvre::whereNull('salle_id')->where('theme', 'like', 'Construction%')->update(['salle_id' => $constructions->id]);
    }

    /** Salle retrouvée par son nom, ou créée (modifiable par défaut). */
    private function salle(string $nom, string $theme, string $description, string $plan): Salle
    {
        $salle = Salle::firstOrNew(['nom' => $nom]);

        if (! $salle->exists) {
            $salle->fill([
                'theme'       => $theme,
                'description' => $description,
                'plan_url'    => $plan,
            ]);
            $salle->editable = true;
            $salle->save();
        }

        return $salle;
    }
}
