<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use App\Models\Oeuvre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentaireController extends Controller
{
    /**
     * Règles de validation communes à la création et à la modification.
     */
    private function regles(): array
    {
        return [
            'titre'   => ['required', 'string', 'max:100'],
            'contenu' => ['required', 'string', 'max:5000'],
            'note'    => ['required', 'integer', 'between:0,5'],
        ];
    }

    /**
     * Poste un commentaire sur une oeuvre.
     */
    public function store(Request $request, Oeuvre $oeuvre)
    {
        // Tableau [classe, oeuvre] : la policy reçoit l'oeuvre en 2e paramètre
        Gate::authorize('create', [Commentaire::class, $oeuvre]);

        $donnees = $request->validate($this->regles());

        $commentaire = new Commentaire();
        $commentaire->titre = $donnees['titre'];
        $commentaire->contenu = $donnees['contenu'];
        $commentaire->note = $donnees['note'];
        $commentaire->user_id = $request->user()->id;   // l'auteur = TOUJOURS l'utilisateur connecté
        $commentaire->oeuvre_id = $oeuvre->id;
        $commentaire->save();                           // created_at = date du post, rempli automatiquement

        return redirect()
            ->to(route('oeuvres.show', $oeuvre) . '#commentaires')
            ->with('success', 'Votre commentaire a bien été publié.');
    }

    /**
     * Formulaire de modification d'un commentaire.
     */
    public function edit(Commentaire $commentaire)
    {
        Gate::authorize('update', $commentaire);

        return view('commentaires.edit', ['commentaire' => $commentaire]);
    }

    /**
     * Enregistre la modification.
     */
    public function update(Request $request, Commentaire $commentaire)
    {
        Gate::authorize('update', $commentaire);

        $donnees = $request->validate($this->regles());

        // On ne change ni l'auteur ni l'oeuvre : seulement le contenu du commentaire
        $commentaire->titre = $donnees['titre'];
        $commentaire->contenu = $donnees['contenu'];
        $commentaire->note = $donnees['note'];
        $commentaire->save();

        return redirect()
            ->to(route('oeuvres.show', $commentaire->oeuvre_id) . '#commentaires')
            ->with('success', 'Le commentaire a bien été modifié.');
    }

    /**
     * Supprime un commentaire.
     */
    public function destroy(Commentaire $commentaire)
    {
        Gate::authorize('delete', $commentaire);

        // On garde l'id de l'oeuvre AVANT la suppression pour la redirection
        $oeuvreId = $commentaire->oeuvre_id;
        $commentaire->delete();

        return redirect()
            ->to(route('oeuvres.show', $oeuvreId) . '#commentaires')
            ->with('success', 'Le commentaire a bien été supprimé.');
    }
}