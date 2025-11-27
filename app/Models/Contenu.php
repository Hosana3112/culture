<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Contenu
 * 
 * @property int $id
 * @property string $titre
 * @property string $texte
 * @property Carbon $date_creation
 * @property string $statut
 * @property int|null $parend_id
 * @property Carbon|null $date_validation
 * @property int $type_contenu_id
 * @property int $auteur_id
 * @property int $region_id
 * @property int|null $moderateur_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * 
 * @property Collection|Commentaire[] $commentaires
 * @property Collection|Media[] $media
 *
 * @package App\Models
 */
class Contenu extends Model
{
	protected $table = 'contenus';

	protected $casts = [
		'date_creation' => 'datetime',
		'parend_id' => 'int',
		'date_validation' => 'datetime',
		'type_contenu_id' => 'int',
		'auteur_id' => 'int',
		'region_id' => 'int',
		'moderateur_id' => 'int'
	];

	protected $fillable = [
		'titre',
		'texte',
		'date_creation',
		'statut',
		'parend_id',
		'date_validation',
		'type_contenu_id',
		'auteur_id',
		'region_id',
		'moderateur_id'
	];

	public function commentaires()
	{
		return $this->hasMany(Commentaire::class);
	}

	public function media()
	{
		return $this->hasMany(Media::class, 'contenu_id');
	}
}
