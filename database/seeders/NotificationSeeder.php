<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\Utilisateur;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer le premier utilisateur pour les tests
        $user = Utilisateur::first();

        if ($user) {
            Notification::create([
                'user_id' => $user->id_user,
                'type' => 'inscription_confirmed',
                'message' => 'Votre inscription à l\'événement "Conférence Tech 2026" a été confirmée.',
                'data' => ['event_id' => 1],
                'read_at' => null,
            ]);

            Notification::create([
                'user_id' => $user->id_user,
                'type' => 'event_reminder',
                'message' => 'Rappel : L\'événement "Atelier Développement Web" commence dans 24 heures.',
                'data' => ['event_id' => 2],
                'read_at' => null,
            ]);

            Notification::create([
                'user_id' => $user->id_user,
                'type' => 'event_validated',
                'message' => 'Votre événement "Formation Laravel Avancé" a été validé par l\'administrateur.',
                'data' => ['event_id' => 3],
                'read_at' => now(), // Cette notification est déjà lue
            ]);

            Notification::create([
                'user_id' => $user->id_user,
                'type' => 'message_received',
                'message' => 'Vous avez reçu un nouveau message de l\'organisateur.',
                'data' => ['sender_id' => 2],
                'read_at' => null,
            ]);
        }
    }
}
