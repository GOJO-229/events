<?php

namespace App\Models;

use App\Enums\RoleType;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Utilisateur extends Authenticatable
{
    use Notifiable, HasFactory;

    protected $primaryKey = 'id_user';

    protected $with = ['role'];

    protected $fillable = [
        'email',
        'mot_de_passe',
        'tel',
        'id_personne',
        'id_role',
    ];

    protected $hidden = [
        'mot_de_passe',
        'remember_token',
    ];

    // Overriding the default password field name for Laravel Auth
    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    public function personne()
    {
        return $this->belongsTo(Personne::class, 'id_personne');
    }

    public function role()
    {
        return $this->belongsTo(Role::class, 'id_role');
    }

    public function participant()
    {
        return $this->hasOne(Participant::class, 'id_user');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'user_id');
    }

    public function isAdmin(): bool
    {
        return $this->role?->nom_role === RoleType::Administrateur->value;
    }

    public function isOrganisateur(): bool
    {
        return $this->role?->nom_role === RoleType::Organisateur->value;
    }

    public function hasDashboardAccess(): bool
    {
        return $this->isAdmin() || $this->isOrganisateur() || $this->canCreateEvents();
    }

    public function canCreateEvents(): bool
    {
        return true; // Tous les utilisateurs peuvent créer des événements
    }

    // Permissions Administrateur
    public function canManageAllAccounts(): bool
    {
        return $this->isAdmin();
    }

    public function canCreateAndDeleteEvents(): bool
    {
        return $this->isAdmin();
    }

    public function canAccessAuditLogs(): bool
    {
        return $this->isAdmin();
    }

    public function canConfigureSSO(): bool
    {
        return $this->isAdmin();
    }

    public function canManageAllUserRoles(): bool
    {
        return $this->isAdmin();
    }

    // Permissions Organisateur
    public function canCreateOwnEvents(): bool
    {
        return $this->isOrganisateur();
    }

    public function canManageInscriptions(): bool
    {
        return $this->isOrganisateur();
    }

    public function canSendEmails(): bool
    {
        return $this->isOrganisateur();
    }

    public function canAccessOwnEventStats(): bool
    {
        return $this->isOrganisateur();
    }

    public function canOnlySeeOwnOrganization(): bool
    {
        return $this->isOrganisateur();
    }

    // Permissions Participant
    public function canViewOwnProgram(): bool
    {
        return $this->role?->nom_role === RoleType::Participant->value;
    }

    public function canNetworkWithParticipants(): bool
    {
        return $this->role?->nom_role === RoleType::Participant->value;
    }

    public function canDownloadQR(): bool
    {
        return $this->role?->nom_role === RoleType::Participant->value;
    }

    public function hasNoBackofficeAccess(): bool
    {
        return $this->role?->nom_role === RoleType::Participant->value;
    }

    public function cannotSeeOtherParticipants(): bool
    {
        return $this->role?->nom_role === RoleType::Participant->value;
    }

    /**
     * Promouvoir l'utilisateur au rôle Organisateur
     */
    public function promoteToOrganisateur(): bool
    {
        if ($this->isAdmin()) {
            return false; // L'admin reste admin
        }

        $organisateurRole = Role::where('nom_role', RoleType::Organisateur->value)->first();
        if ($organisateurRole) {
            $this->id_role = $organisateurRole->id_role;
            return $this->save();
        }
        return false;
    }

    public function evenements()
    {
        return $this->hasMany(Evenement::class, 'id_organisateur');
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function messages()
    {
        return Message::where('sender_id', $this->id_user)
                      ->orWhere('receiver_id', $this->id_user);
    }

    public function unreadMessagesCount()
    {
        try {
            return $this->receivedMessages()->unread()->count();
        } catch (\Exception $e) {
            // Retourner 0 si la table des messages n'existe pas encore
            return 0;
        }
    }

    public function unreadNotificationsCount()
    {
        try {
            return $this->notifications()->unread()->count();
        } catch (\Exception $e) {
            // Retourner 0 si la table des notifications n'existe pas encore
            return 0;
        }
    }
}
