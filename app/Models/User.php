<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Vite;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => Role::class,
        ];
    }

    /**
     * Œuvres aimées par l'utilisateur (table pivot "likes").
     */
    public function oeuvresAimees(): BelongsToMany
    {
        return $this->belongsToMany(Oeuvre::class, 'likes');
    }

    /**
     * Commentaires postés par l'utilisateur.
     */
    public function commentaires(): HasMany
    {
        return $this->hasMany(Commentaire::class);
    }

    /**
     * Salles dont l'utilisateur (commissaire) a la charge.
     */
    public function salles(): HasMany
    {
        return $this->hasMany(Salle::class, 'commissaire_id');
    }

    public function isCommissaire(): bool
    {
        return $this->role === Role::COMMISSAIRE;
    }

    /**
     * URL de l'avatar, ou image par défaut si l'utilisateur n'en a pas.
     */
    public function avatarUrl(): string
    {
        return $this->avatar
            ? Storage::disk('public')->url($this->avatar)
            : Vite::asset('resources/images/no-profile-picture.png');
    }
}
