<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class OeuvreController extends Controller
{
    /**
     * Liste de toutes les oeuvres (exposées ou non).
     */
    public function index()
    {
        // with('salle') : charge les salles en UNE requête au lieu d'une par oeuvre
        $oeuvres = Oeuvre::with('salle')->orderBy('nom')->get();

        return view('oeuvres.index', ['oeuvres' => $oeuvres]);
    }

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
            ->route('oeuvres.show', $oeuvre)
            ->with('success', "L'oeuvre « {$oeuvre->nom} » a bien été créée.");
    }

    /**
     * Affiche le détail d'une oeuvre.
     */
    public function show(Oeuvre $oeuvre)
    {
        // load() : charge les relations dont la vue a besoin, en peu de requêtes
        $oeuvre->load([
            'salle',
            'tags',
            // Seulement les commentaires valides, du plus récent au plus ancien,
            // avec leur auteur (user) chargé en même temps
            'commentaires' => fn ($query) => $query->where('valide', true)->latest()->with('user'),
        ]);

        // loadCount() : compte sans charger tous les likes en mémoire
        // "likes as nb_likes" : le résultat sera dans $oeuvre->nb_likes
        $oeuvre->loadCount([
            'likes as nb_likes' => fn ($query) => $query->where('likes.avis', true),
            'likes as nb_dislikes' => fn ($query) => $query->where('likes.avis', false),
        ]);

        return view('oeuvres.show', ['oeuvre' => $oeuvre]);
    }

    /**
     * Supprime une oeuvre.
     */
    public function destroy(Oeuvre $oeuvre)
    {
        // Appelle OeuvrePolicy::delete($user, $oeuvre) : 403 si refusé
        Gate::authorize('delete', $oeuvre);

        // On garde ces infos AVANT la suppression : après, l'oeuvre n'existe plus
        $nom = $oeuvre->nom;
        $fichiers = [$oeuvre->media_url, $oeuvre->thumbnail_url];

        // Les likes, commentaires et liens avec les tags sont supprimés
        // automatiquement par la base (clés étrangères en onDelete cascade).
        $oeuvre->delete();

        // On supprime les images du disque SEULEMENT si aucune autre oeuvre ne les utilise :
        // les oeuvres du seeder partagent les mêmes images (thumbnail-1.jpg, etc.).
        foreach ($fichiers as $fichier) {
            $encoreUtilise = Oeuvre::where('media_url', $fichier)
                ->orWhere('thumbnail_url', $fichier)
                ->exists();

            if (! $encoreUtilise) {
                Storage::disk('public')->delete($fichier);
            }
        }

        return redirect()
            ->route('oeuvres.index')
            ->with('success', "L'oeuvre « {$nom} » a bien été supprimée.");
    }
}