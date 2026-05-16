<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Personne extends Model
{
    use HasFactory;
    protected $primaryKey = 'id_personne';

    protected $fillable = [
        'nom',
        'prenom',
    ];

    public function utilisateur()
    {
        return $this->hasOne(Utilisateur::class, 'id_personne');
    }
}
