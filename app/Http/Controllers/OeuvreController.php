<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OeuvreController extends Controller
{
    /**
     * Affiche le formulaire de création.
     */
    public function create()
    {
        // Appelle OeuvrePolicy::create() : erreur 403 si l'utilisateur n'a pas le droit
        Gate::authorize('create', Oeuvre::class);

        return view('oeuvres.create');
    }

    /**
     * Enregistre la nouvelle oeuvre.
     */
    public function store(Request $request)
    {
        // On revérifie ici : on peut envoyer un POST sans passer par le formulaire
        Gate::authorize('create', Oeuvre::class);

        // Si une règle échoue, Laravel renvoie automatiquement sur le formulaire
        // avec les erreurs ($errors) et les anciennes valeurs (old()).
        $donnees = $request->validate([
            'nom'           => ['required', 'string', 'max:100'],
            'theme'         => ['required', 'string', 'max:50'],
            'auteur'        => ['required', 'string', 'max:100'],
            'description'   => ['required', 'string'],
            'date_creation' => ['nullable', 'date'],
            'media'         => ['required', 'image', 'max:4096'],     // 4 Mo max
            'thumbnail'     => ['required', 'image', 'max:1024'],     // 1 Mo max
        ]);

        $oeuvre = new Oeuvre();
        $oeuvre->nom = $donnees['nom'];
        $oeuvre->theme = $donnees['theme'];
        $oeuvre->auteur = $donnees['auteur'];
        $oeuvre->description = $donnees['description'];
        $oeuvre->date_creation = $donnees['date_creation'] ?? now();

        // store() range le fichier sur le disque "public" (storage/app/public)
        // et renvoie son chemin, ex : "images/oeuvres/aZ3x....jpg"
        $oeuvre->media_url = $request->file('media')->store('images/oeuvres', 'public');
        $oeuvre->thumbnail_url = $request->file('thumbnail')->store('images/thumbnails', 'public');

        // Pas de salle à la création : voir le ticket "Exposer / retirer une oeuvre"
        $oeuvre->salle_id = null;
        $oeuvre->coord_x = null;
        $oeuvre->coord_y = null;

        $oeuvre->save();

        return redirect()
            ->route('oeuvres.create')
            ->with('success', "L'oeuvre « {$oeuvre->nom} » a bien été créée.");
    }
}