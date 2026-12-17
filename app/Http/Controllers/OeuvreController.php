<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Models\Salle;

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

        return view('oeuvres.create', [
            'tags' => Tag::orderBy('intitule')->get(),   // tous les tags, pour les cases à cocher
        ]);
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
            'tags'          => ['nullable', 'array'],                 // tags[] : tableau d'ids
            'tags.*'        => ['integer', 'exists:tags,id'],         // chaque id doit exister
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

        // Les tags se rattachent APRÈS le save() : il faut que l'oeuvre ait un id
        // sync() : la table oeuvre_tag contiendra exactement ces ids (aucun si rien n'est coché)
        $oeuvre->tags()->sync($donnees['tags'] ?? []);

        return redirect()
            ->route('oeuvres.show', $oeuvre)
            ->with('success', "L'oeuvre « {$oeuvre->nom} » a bien été créée.");
    }

    /**
     * Affiche le détail d'une oeuvre.
     */
    public function show(Request $request, Oeuvre $oeuvre)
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

        // Avis de l'utilisateur connecté : true (like), false (dislike) ou null (pas d'avis / pas connecté)
        $monAvis = null;
        if ($request->user() !== null) {
            $lien = $oeuvre->likes()->wherePivot('user_id', $request->user()->id)->first();
            if ($lien !== null) {
                $monAvis = (bool) $lien->pivot->avis;
            }
        }

        // Salles dans lesquelles l'utilisateur connecté a le droit d'exposer CETTE oeuvre
        // (vide si pas connecté, si l'oeuvre est déjà exposée, ou si aucune salle ne lui appartient)
        $sallesPossibles = collect();
        if ($request->user() !== null && $oeuvre->salle_id === null) {
            $sallesPossibles = Salle::orderBy('nom')->get()
                ->filter(fn (Salle $salle) => $request->user()->can('exposer', [$oeuvre, $salle]));
        }

        return view('oeuvres.show', [
            'oeuvre' => $oeuvre,
            'monAvis' => $monAvis,
            'sallesPossibles' => $sallesPossibles,
        ]);
    }

    /**
     * Like / dislike / annulation de l'avis de l'utilisateur connecté.
     */
    public function donnerAvis(Request $request, Oeuvre $oeuvre)
    {
        // Le bouton cliqué envoie avis=like ou avis=dislike : on refuse toute autre valeur
        $donnees = $request->validate([
            'avis' => ['required', 'in:like,dislike'],
        ]);

        $nouvelAvis = $donnees['avis'] === 'like';   // true = like, false = dislike
        $userId = $request->user()->id;

        // L'utilisateur a-t-il déjà un avis sur cette oeuvre ?
        $lien = $oeuvre->likes()->wherePivot('user_id', $userId)->first();

        if ($lien === null) {
            // Pas encore d'avis : on crée la ligne dans la table likes
            $oeuvre->likes()->attach($userId, ['avis' => $nouvelAvis]);
        } elseif ((bool) $lien->pivot->avis === $nouvelAvis) {
            // Même bouton recliqué : on annule l'avis (ni like, ni dislike)
            $oeuvre->likes()->detach($userId);
        } else {
            // Avis inverse : like -> dislike, ou dislike -> like
            $oeuvre->likes()->updateExistingPivot($userId, ['avis' => $nouvelAvis]);
        }

        // Retour sur la page de l'oeuvre, directement au niveau du bloc des avis
        return redirect()->to(route('oeuvres.show', $oeuvre) . '#avis');
    }

    public function exposer(Request $request, Oeuvre $oeuvre)
    {
        $donnees = $request->validate([
            'salle_id' => ['required', 'integer', 'exists:salles,id'],
            // Coordonnées OBLIGATOIRES, en pourcentage du plan (centre de l'oeuvre)
            'coord_x'  => ['required', 'integer', 'between:0,100'],
            'coord_y'  => ['required', 'integer', 'between:0,100'],
        ]);

        $salle = Salle::findOrFail($donnees['salle_id']);

        // Vérifie que l'oeuvre n'est exposée nulle part ET que l'utilisateur gère cette salle
        Gate::authorize('exposer', [$oeuvre, $salle]);

        $oeuvre->salle_id = $salle->id;
        $oeuvre->coord_x = $donnees['coord_x'];
        $oeuvre->coord_y = $donnees['coord_y'];
        $oeuvre->save();

        return redirect()
            ->to(route('oeuvres.show', $oeuvre) . '#exposition')
            ->with('success', "L'oeuvre est maintenant exposée dans la salle « {$salle->nom} ».");
    }

    /**
     * Retire une oeuvre de sa salle : elle continue d'exister, mais n'est plus exposée.
     */
    public function retirer(Oeuvre $oeuvre)
    {
        Gate::authorize('retirer', $oeuvre);

        $nomSalle = $oeuvre->salle->nom;

        $oeuvre->salle_id = null;
        $oeuvre->coord_x = null;
        $oeuvre->coord_y = null;
        $oeuvre->save();

        return redirect()
            ->to(route('oeuvres.show', $oeuvre) . '#exposition')
            ->with('success', "L'oeuvre a été retirée de la salle « {$nomSalle} ».");
    }


    /**
     * Affiche le formulaire de modification.
     */
    public function edit(Oeuvre $oeuvre)
    {
        // Appelle OeuvrePolicy::update($user, $oeuvre) : 403 si refusé
        Gate::authorize('update', $oeuvre);

        return view('oeuvres.edit', [
            'oeuvre' => $oeuvre,
            'tags' => Tag::orderBy('intitule')->get(),
        ]);
    }

    /**
     * Enregistre les modifications.
     */
    public function update(Request $request, Oeuvre $oeuvre)
    {
        Gate::authorize('update', $oeuvre);

        // Mêmes règles que la création, SAUF les images : facultatives ici.
        // Si on n'envoie pas de nouvelle image, on garde l'ancienne.
        $donnees = $request->validate([
            'nom'           => ['required', 'string', 'max:100'],
            'theme'         => ['required', 'string', 'max:50'],
            'auteur'        => ['required', 'string', 'max:100'],
            'description'   => ['required', 'string'],
            'date_creation' => ['nullable', 'date'],
            'media'         => ['nullable', 'image', 'max:4096'],
            'thumbnail'     => ['nullable', 'image', 'max:1024'],
            'tags'          => ['nullable', 'array'],
            'tags.*'        => ['integer', 'exists:tags,id'],
        ]);

        $oeuvre->nom = $donnees['nom'];
        $oeuvre->theme = $donnees['theme'];
        $oeuvre->auteur = $donnees['auteur'];
        $oeuvre->description = $donnees['description'];
        // Si le champ date est vidé, on garde la date actuelle
        $oeuvre->date_creation = $donnees['date_creation'] ?? $oeuvre->date_creation;

        // On retient les anciennes images pour les supprimer APRÈS l'enregistrement
        $anciennesImages = [];

        if ($request->hasFile('media')) {
            $anciennesImages[] = $oeuvre->media_url;
            $oeuvre->media_url = $request->file('media')->store('images/oeuvres', 'public');
        }

        if ($request->hasFile('thumbnail')) {
            $anciennesImages[] = $oeuvre->thumbnail_url;
            $oeuvre->thumbnail_url = $request->file('thumbnail')->store('images/thumbnails', 'public');
        }

        // salle_id, coord_x et coord_y ne sont PAS modifiés ici :
        // c'est le rôle du ticket "Exposer / retirer une oeuvre d'une salle".

        $oeuvre->save();

        // Ajoute les tags cochés, retire les tags décochés, en une seule ligne
        $oeuvre->tags()->sync($donnees['tags'] ?? []);

        foreach ($anciennesImages as $chemin) {
            $this->supprimerImageSiInutilisee($chemin);
        }

        return redirect()
            ->route('oeuvres.show', $oeuvre)
            ->with('success', "L'oeuvre « {$oeuvre->nom} » a bien été modifiée.");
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

        foreach ($fichiers as $chemin) {
            $this->supprimerImageSiInutilisee($chemin);
        }

        return redirect()
            ->route('oeuvres.index')
            ->with('success', "L'oeuvre « {$nom} » a bien été supprimée.");
    }

    /**
     * Supprime une image du disque SEULEMENT si plus aucune oeuvre ne l'utilise :
     * les oeuvres du seeder partagent les mêmes images (thumbnail-1.jpg, etc.).
     */
    private function supprimerImageSiInutilisee(?string $chemin): void
    {
        if ($chemin === null) {
            return;
        }

        $encoreUtilisee = Oeuvre::where('media_url', $chemin)
            ->orWhere('thumbnail_url', $chemin)
            ->exists();

        if (! $encoreUtilisee) {
            Storage::disk('public')->delete($chemin);
        }
    }
}