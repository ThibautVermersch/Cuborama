<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagsSeeder extends Seeder {
    /**
     * Tags de la galerie (liste fixe, 20 caractères maximum chacun).
     *
     * @return void
     */
    public function run() {
        $intitules = [
            'Paysages',
            'Construction',
            'Autres Mondes',
            'Sous Terrain',
            'Naturelles',
            'Reproduction',
            'Technique',
            'Impressionnant',
        ];

        // firstOrCreate : relancer le seeder (ex. au déploiement) ne crée pas de tags en double
        foreach ($intitules as $intitule) {
            Tag::firstOrCreate(['intitule' => $intitule]);
        }
    }
}
