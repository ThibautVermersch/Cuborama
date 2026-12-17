<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    /**
     * Seed the application's database.
     *
     * Plus de salles, d'œuvres ni de tags générés aléatoirement :
     * seulement les comptes de test, les listes fixes des tags et des œuvres, et la salle d'accueil.
     *
     * @return void
     */
    public function run() {
        $this->call(UserSeeder::class);
        $this->call(TagsSeeder::class);
        $this->call(OeuvresSeeder::class);
        // Paysages (Nether, n°1) et Constructions (End, n°2), puis la salle d'accueil (Aether, via SalleAccueilSeeder)
        $this->call(SallesDimensionsSeeder::class);
    }
}
