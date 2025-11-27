<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Commentaire
 * 
 * @property int $id_commentaire
 * @property string $texte
 * @property int $note
 * @property Carbon $date
 * @property int $user_id
 * @property int $contenu_id
 * 
 * @property Contenu $contenu
 * @property Utilisateur $utilisateur
 *
 * @package App\Models
 */
class Commentaire extends Model
{
	protected $table = 'commentaires';
	protected $primaryKey = 'id_commentaire';
	public $timestamps = false;

	protected $casts = [
		'note' => 'int',
		'date' => 'datetime',
		'user_id' => 'int',
		'contenu_id' => 'int'
	];

	protected $fillable = [
		'texte',
		'note',
		'date',
		'user_id',
		'contenu_id'
	];

	public function contenu()
	{
		return $this->belongsTo(Contenu::class);
	}

	public function utilisateur()
	{
		return $this->belongsTo(Utilisateur::class, 'user_id');
	}
}
