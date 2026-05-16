<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Message;
use App\Models\Utilisateur;
use App\Models\Evenement;

class MessageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer quelques utilisateurs et événements existants
        $users = Utilisateur::with('role')->get();
        $events = Evenement::all();

        if ($users->isEmpty() || $events->isEmpty()) {
            $this->command->info('Aucun utilisateur ou événement trouvé. Le seeder ne peut pas créer de messages.');
            return;
        }

        // Créer des exemples de messages
        $messages = [
            [
                'sender_id' => $users->where('role.nom_role', 'participant')->first()?->id_user ?? $users->first()->id_user,
                'receiver_id' => $users->where('role.nom_role', 'organisateur')->first()?->id_user ?? $users->last()->id_user,
                'event_id' => $events->first()->id_evenement,
                'subject' => 'Question sur l\'événement',
                'content' => 'Bonjour, j\'aimerais savoir s\'il y aura des places disponibles pour l\'événement de demain ?',
                'is_read' => false,
                'created_at' => now()->subDays(2),
            ],
            [
                'sender_id' => $users->where('role.nom_role', 'organisateur')->first()?->id_user ?? $users->first()->id_user,
                'receiver_id' => $users->where('role.nom_role', 'participant')->first()?->id_user ?? $users->last()->id_user,
                'event_id' => $events->first()->id_evenement,
                'subject' => 'Réponse à votre question',
                'content' => 'Bonjour ! Oui, il reste encore quelques places disponibles. Vous pouvez vous inscrire directement sur le site.',
                'is_read' => true,
                'created_at' => now()->subDays(1),
            ],
            [
                'sender_id' => $users->where('role.nom_role', 'participant')->first()?->id_user ?? $users->first()->id_user,
                'receiver_id' => $users->where('role.nom_role', 'admin')->first()?->id_user ?? $users->last()->id_user,
                'event_id' => null,
                'subject' => 'Suggestion d\'amélioration',
                'content' => 'Bonjour, j\'aimerais suggérer d\'ajouter une fonctionnalité de rappel automatique pour les événements.',
                'is_read' => false,
                'created_at' => now()->subHours(5),
            ],
        ];

        foreach ($messages as $messageData) {
            Message::create($messageData);
        }

        $this->command->info('Messages d\'exemple créés avec succès !');
    }
}
