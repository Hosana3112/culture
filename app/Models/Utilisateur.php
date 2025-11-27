<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Class Utilisateur
 * 
 * @property int $id
 * @property string $nom
 * @property string $prenom
 * @property string $email
 * @property string $mot_de_passe
 * @property string $sexe
 * @property Carbon $date_inscription
 * @property Carbon $date_naissance
 * @property string|null $statut
 * @property string|null $photo
 * @property int $langue_id
 * @property int $role_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Langue $langue
 * @property Role $role
 * @property Collection|Commentaire[] $commentaires
 *
 * @package App\Models
 */
class Utilisateur extends Authenticatable // CORRECTION : "Authenticatable" pas "Authentificable"
{
    use Notifiable;

    protected $table = 'utilisateurs';

    // CORRECTION : Ajouter les champs exacts de votre table
    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'mot_de_passe',
        'sexe',
        'date_inscription',
        'date_naissance',
        'statut',
        'photo',
        'langue_id',
        'role_id'
    ];

    // CORRECTION : Cacher le mot_de_passe et ajouter remember_token
    protected $hidden = [
        'mot_de_passe',
        'remember_token',
    ];

    // CORRECTION : Ajouter les casts pour les dates
    protected $casts = [
        'date_inscription' => 'datetime',
        'date_naissance' => 'date',
        'email_verified_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the password for the user.
     * Surcharge pour utiliser "mot_de_passe" au lieu de "password"
     */
    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    /**
     * Get the column name for the "remember me" token.
     */
    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    /**
     * Get the user's full name.
     */
    public function getNomCompletAttribute()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    public function langue()
    {
        return $this->belongsTo(Langue::class, 'langue_id');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function commentaires()
    {
        return $this->hasMany(Commentaire::class, 'user_id');
    }
}