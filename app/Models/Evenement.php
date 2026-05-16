<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    protected $primaryKey = 'id_evenement';

    protected $fillable = [
        'titre',
        'description',
        'date_debut',
        'date_fin',
        'lieu',
        'capacite',
        'image',
        'statut',
        'prix',
        'id_categorie',
        'id_organisateur',
    ];

    protected function casts(): array
    {
        return [
            'date_debut' => 'datetime',
            'date_fin' => 'datetime',
            'prix' => 'decimal:2',
        ];
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'id_categorie');
    }

    public function categories()
    {
        return $this->belongsToMany(Categorie::class, 'categorie_evenement', 'id_evenement', 'id_categorie');
    }

    public function getPriceLabelAttribute(): string
    {
        return $this->prix > 0 ? number_format($this->prix, 2, ',', ' ') . ' €' : 'Gratuit';
    }

    public function inscriptions()
    {
        return $this->hasMany(Inscription::class, 'id_evenement');
    }

    public function organisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_organisateur');
    }

    public function getImageUrlAttribute()
    {
        return $this->image ? asset($this->image) : asset('TiyaGolfClub-1.0.0/images/Gemini_Generated_Image_adcghzadcghzadcg.png');
    }
}
