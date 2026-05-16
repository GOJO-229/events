<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'message',
        'data',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'read_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(Utilisateur::class, 'user_id');
    }

    public function markAsRead()
    {
        $this->update(['read_at' => now()]);
    }

    public function isRead()
    {
        return !is_null($this->read_at);
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function getTitle()
    {
        return match($this->type) {
            'inscription_confirmed' => 'Inscription confirmée',
            'event_validated' => 'Événement validé',
            'event_rejected' => 'Événement rejeté',
            'event_reminder' => 'Rappel d\'événement',
            'message_received' => 'Nouveau message',
            'event_updated' => 'Événement modifié',
            'registration_deadline' => 'Date limite d\'inscription',
            'event_cancelled' => 'Événement annulé',
            default => 'Notification'
        };
    }

    public function getIcon()
    {
        return match($this->type) {
            'inscription_confirmed' => 'check-circle',
            'event_validated' => 'calendar-check',
            'event_rejected' => 'x-circle',
            'event_reminder' => 'bell',
            'message_received' => 'envelope',
            'event_updated' => 'pencil-square',
            'registration_deadline' => 'clock',
            'event_cancelled' => 'x-octagon',
            default => 'info-circle'
        };
    }

    public function getColor()
    {
        return match($this->type) {
            'inscription_confirmed' => 'success',
            'event_validated' => 'primary',
            'event_rejected' => 'danger',
            'event_reminder' => 'warning',
            'message_received' => 'info',
            'event_updated' => 'secondary',
            'registration_deadline' => 'warning',
            'event_cancelled' => 'danger',
            default => 'secondary'
        };
    }
}
