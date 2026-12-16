<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Commentaire
 *
 * @property int $id
 * @property string $titre
 * @property string $contenu
 * @property int $user_id
 * @property int $oeuvre_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Oeuvre $oeuvre
 * @property-read \App\Models\User $user
 * @method static \Database\Factories\CommentaireFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Commentaire newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Commentaire newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Commentaire query()
 * @method static \Illuminate\Database\Eloquent\Builder|Commentaire whereContenu($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commentaire whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commentaire whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commentaire whereOeuvreId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commentaire whereTitre($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commentaire whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Commentaire whereUserId($value)
 * @mixin \Eloquent
 */
class Commentaire extends Model {
    use HasFactory;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function oeuvre(): BelongsTo {
        return $this->belongsTo(Oeuvre::class);
    }

    /**
     * Contenu prêt à afficher avec {!! !!}, SANS faille XSS.
     * 1) e() échappe TOUT le HTML : <b> devient &lt;b&gt; (affiché comme du texte)
     * 2) on "dé-échappe" uniquement quelques balises simples, SANS attribut.
     *    Un <a href="javascript:..."> ou un <img onerror=...> reste donc échappé, donc inoffensif.
     */
    public function contenuSecurise(): string
    {
        $texte = e($this->contenu);

        $balisesAutorisees = ['p', 'b', 'strong', 'i', 'em', 'u', 'ul', 'ol', 'li'];
        foreach ($balisesAutorisees as $balise) {
            $texte = str_ireplace(
                ["&lt;{$balise}&gt;", "&lt;/{$balise}&gt;"],
                ["<{$balise}>", "</{$balise}>"],
                $texte
            );
        }

        // <br>, <br/> et <br /> sont acceptés
        $texte = str_ireplace(['&lt;br&gt;', '&lt;br/&gt;', '&lt;br /&gt;'], '<br>', $texte);

        // Les retours à la ligne tapés dans le textarea deviennent des <br>
        return nl2br($texte);
    }
}
