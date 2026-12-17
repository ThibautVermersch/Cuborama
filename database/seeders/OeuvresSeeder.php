<?php

namespace Database\Seeders;

use App\Models\Oeuvre;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OeuvresSeeder extends Seeder {
    /**
     * Œuvres de la galerie (liste fixe).
     * Les images viennent de resources/images/oeuvres/ et sont copiées sur le disque
     * "public" (storage/app/public), comme le fait le formulaire de création, sous un
     * nom sans espaces ni accents (ex. "champ fleur.webp" -> "champs-fleurs.webp").
     * Les tags sont retrouvés par leur intitulé (TagsSeeder doit être lancé avant).
     *
     * On peut relancer ce seeder seul : une œuvre qui existe déjà (même nom) est
     * mise à jour au lieu d'être créée en double.
     *
     * @return void
     */
    public function run() {
        $oeuvres = [
            ['nom' => 'ChocoPie',         'auteur' => 'ChocoPie',             'image' => 'ChocoPie.jpg',          'theme' => 'Paysages',     'tags' => ['Paysages']],
            ['nom' => 'Louvre',           'auteur' => 'ChocoPie',             'image' => 'louvre.jpg',            'theme' => 'Construction', 'tags' => ['Construction']],
            ['nom' => 'Cave',             'auteur' => 'alexcube',             'image' => 'cave.jpg',              'theme' => 'Paysages',     'tags' => ['Sous Terrain']],
            ['nom' => 'Champs fleurs',    'auteur' => 'Kingdom_of_Castilla',  'image' => 'champ fleur.webp',      'theme' => 'Paysages',     'tags' => ['Naturelles']],
            ['nom' => 'Forêt Sakura',     'auteur' => 'Pristine_war_8590',    'image' => 'foret sakura.webp',     'theme' => 'Paysages',     'tags' => ['Naturelles']],
            ['nom' => 'Lumière',          'auteur' => 'MinecraftPhotography', 'image' => 'lumière.jpg',           'theme' => 'Construction', 'tags' => ['Impressionnant', 'Technique']],
            ['nom' => 'Montagne château', 'auteur' => 'MinecraftPhotography', 'image' => 'montagne chateau.webp', 'theme' => 'Construction', 'tags' => ['Impressionnant', 'Technique']],
            ['nom' => 'Château montagne', 'auteur' => 'Inconnu',              'image' => 'chateau montagne.webp', 'theme' => 'Construction', 'tags' => ['Construction', 'Impressionnant', 'Technique']],
            ['nom' => 'Sakura',           'auteur' => 'MinecraftPhotography', 'image' => 'sakura.jpg',            'theme' => 'Paysages',     'tags' => ['Naturelles']],
            ['nom' => 'Ville',            'auteur' => 'Wasalpha',             'image' => 'ville.jpg',             'theme' => 'Construction', 'tags' => ['Impressionnant', 'Technique']],
        ];

        foreach ($oeuvres as $infos) {
            // Copie de l'image sur le disque public, sous un nom propre pour les URL
            $fichier = Str::slug($infos['nom']) . '.' . pathinfo($infos['image'], PATHINFO_EXTENSION);
            $contenu = file_get_contents(resource_path('images/oeuvres/' . $infos['image']));
            Storage::disk('public')->put('images/oeuvres/' . $fichier, $contenu);
            Storage::disk('public')->put('images/thumbnails/' . $fichier, $contenu);

            $oeuvre = Oeuvre::where('nom', $infos['nom'])->first() ?? new Oeuvre();
            $oeuvre->nom = $infos['nom'];
            $oeuvre->auteur = $infos['auteur'];
            $oeuvre->theme = $infos['theme'];
            $oeuvre->description = 'Œuvre de ' . $infos['auteur'] . '.';
            $oeuvre->date_creation ??= now();
            $oeuvre->media_url = 'images/oeuvres/' . $fichier;
            $oeuvre->thumbnail_url = 'images/thumbnails/' . $fichier;
            $oeuvre->save();

            $oeuvre->tags()->sync(Tag::whereIn('intitule', $infos['tags'])->pluck('id'));
        }
    }
}
