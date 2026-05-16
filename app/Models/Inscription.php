<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inscription extends Model
{
    protected $primaryKey = 'id_inscription';

    protected $fillable = [
        'date_inscription',
        'statut',
        'id_participant',
        'id_evenement',
        'qr_token',
        'used_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'date_inscription' => 'datetime',
            'used_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function participant()
    {
        return $this->belongsTo(Participant::class, 'id_participant');
    }

    public function evenement()
    {
        return $this->belongsTo(Evenement::class, 'id_evenement');
    }
}
