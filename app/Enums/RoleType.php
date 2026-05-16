<?php

namespace App\Enums;

enum RoleType: string
{
    case Administrateur = 'Administrateur';
    case Organisateur   = 'Organisateur';
    case Participant    = 'Participant';
}
