<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class TagController extends Controller
{
    /**
     * Page d'administration : liste des tags + formulaire d'ajout.
     */
    public function index()
    {
        Gate::authorize('viewAny', Tag::class);

        // withCount('oeuvres') : ajoute $tag->oeuvres_count (nombre d'oeuvres qui ont ce tag)
        $tags = Tag::withCount('oeuvres')->orderBy('intitule')->get();

        return view('tags.index', ['tags' => $tags]);
    }

    /**
     * Crée un tag.
     */
    public function store(Request $request)
    {
        Gate::authorize('create', Tag::class);

        $donnees = $request->validate([
            // unique:tags,intitule : refuse un tag qui existe déjà
            'intitule' => ['required', 'string', 'max:20', 'unique:tags,intitule'],
        ]);

        $tag = new Tag();
        $tag->intitule = $donnees['intitule'];
        $tag->save();

        return redirect()
            ->route('tags.index')
            ->with('success', "Le tag « {$tag->intitule} » a bien été créé.");
    }

    /**
     * Formulaire de modification.
     */
    public function edit(Tag $tag)
    {
        Gate::authorize('update', $tag);

        return view('tags.edit', ['tag' => $tag]);
    }

    /**
     * Enregistre la modification.
     */
    public function update(Request $request, Tag $tag)
    {
        Gate::authorize('update', $tag);

        $donnees = $request->validate([
            // ignore($tag->id) : le tag peut garder son propre intitulé sans être "en double"
            'intitule' => ['required', 'string', 'max:20', Rule::unique('tags', 'intitule')->ignore($tag->id)],
        ]);

        $tag->intitule = $donnees['intitule'];
        $tag->save();

        return redirect()
            ->route('tags.index')
            ->with('success', "Le tag « {$tag->intitule} » a bien été modifié.");
    }

    /**
     * Supprime un tag.
     */
    public function destroy(Tag $tag)
    {
        Gate::authorize('delete', $tag);

        $intitule = $tag->intitule;

        // Les liens avec les oeuvres (table oeuvre_tag) sont supprimés automatiquement
        // par la base (clé étrangère en onDelete cascade). Les oeuvres, elles, restent.
        $tag->delete();

        return redirect()
            ->route('tags.index')
            ->with('success', "Le tag « {$intitule} » a bien été supprimé.");
    }
}