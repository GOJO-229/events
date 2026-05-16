<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $primaryKey = 'id_categorie';

    protected $fillable = [
        'libelle',
        'description',
    ];

    public function evenements()
    {
        return $this->belongsToMany(Evenement::class, 'categorie_evenement', 'id_categorie', 'id_evenement');
    }
}
