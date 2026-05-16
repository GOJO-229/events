<?php

namespace App\Enums;

enum EvenementStatut: string
{
    case EnAttente = 'en_attente';
    case Publie = 'publie';
    // case Brouillon = 'brouillon';

    // Méthode pour afficher un label lisible
    public function label(): string
    {
        return match($this) {
            self::EnAttente => 'En attente',
            self::Publie => 'Publié',
            // self::Brouillon => 'Brouillon',
        };
    }

    // Méthode pour afficher un badge Bootstrap
    public function badge(): string
    {
        return match($this) {
            self::EnAttente => '<span class="badge bg-warning">En attente</span>',
            self::Publie => '<span class="badge bg-success">Publié</span>',
            // self::Brouillon => '<span class="badge bg-secondary">Brouillon</span>',
        };
    }
}
