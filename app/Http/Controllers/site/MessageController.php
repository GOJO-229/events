<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Utilisateur;
use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Récupérer les conversations (utilisateurs avec qui on a échangé)
        $conversations = Message::where('sender_id', $user->id_user)
            ->orWhere('receiver_id', $user->id_user)
            ->with(['sender', 'receiver', 'event'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($message) use ($user) {
                return $message->sender_id === $user->id_user ? $message->receiver_id : $message->sender_id;
            })
            ->map(function ($messages, $otherUserId) {
                $latestMessage = $messages->first();
                $otherUser = $latestMessage->sender_id === $otherUserId ? $latestMessage->sender : $latestMessage->receiver;
                $unreadCount = $messages->where('receiver_id', Auth::id())->where('is_read', false)->count();

                return [
                    'user' => $otherUser,
                    'latest_message' => $latestMessage,
                    'unread_count' => $unreadCount,
                    'messages_count' => $messages->count(),
                ];
            });

        return view('site.messages.index', compact('conversations'));
    }

    public function show($userId)
    {
        $user = Auth::user();
        $otherUser = Utilisateur::with('personne')->findOrFail($userId);

        // Marquer les messages comme lus
        Message::where('sender_id', $userId)
            ->where('receiver_id', $user->id_user)
            ->unread()
            ->update(['is_read' => true, 'read_at' => now()]);

        // Récupérer toutes les conversations de l'utilisateur
        $conversations = $this->getConversations($user);

        // Récupérer tous les messages entre les deux utilisateurs
        $messages = Message::betweenUsers($user->id_user, $userId)
            ->with(['sender', 'receiver', 'event'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('site.messages.show', compact('otherUser', 'messages', 'conversations'));
    }

    private function getConversations($user)
    {
        return Message::where('sender_id', $user->id_user)
            ->orWhere('receiver_id', $user->id_user)
            ->with(['sender', 'receiver', 'event'])
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy(function ($message) use ($user) {
                return $message->sender_id === $user->id_user ? $message->receiver_id : $message->sender_id;
            })
            ->map(function ($messages, $otherUserId) {
                $latestMessage = $messages->first();
                $otherUser = $latestMessage->sender_id === $otherUserId ? $latestMessage->sender : $latestMessage->receiver;
                $unreadCount = $messages->where('receiver_id', Auth::id())->where('is_read', false)->count();

                return [
                    'user' => $otherUser,
                    'latest_message' => $latestMessage,
                    'unread_count' => $unreadCount,
                    'messages_count' => $messages->count(),
                ];
            });
    }

    public function create($userId = null, $eventId = null)
    {
        $user = Auth::user();
        $recipients = collect();
        $selectedEvent = null;

        // Si un utilisateur spécifique est sélectionné
        if ($userId) {
            $recipient = Utilisateur::with('personne')->findOrFail($userId);
            $recipients = collect([$recipient]);
        } else {
            // Récupérer tous les utilisateurs avec qui on peut communiquer
            // (organisateurs pour les participants, tous les utilisateurs pour les admins)
            if ($user->isAdmin()) {
                $recipients = Utilisateur::with('personne')->where('id_user', '!=', $user->id_user)->get();
            } elseif ($user->isOrganisateur()) {
                // Les organisateurs peuvent contacter les admins et autres organisateurs
                $recipients = Utilisateur::with('personne')
                    ->where('id_user', '!=', $user->id_user)
                    ->whereIn('id_role', [1, 2]) // Admin et Organisateur
                    ->get();
            } else {
                // Les participants peuvent contacter les organisateurs
                $recipients = Utilisateur::with('personne')
                    ->where('id_user', '!=', $user->id_user)
                    ->where('id_role', 2) // Organisateur
                    ->get();
            }
        }

        // Si un événement est spécifié
        if ($eventId) {
            $selectedEvent = Evenement::findOrFail($eventId);
        }

        return view('site.messages.create', compact('recipients', 'selectedEvent'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'receiver_id' => 'required|exists:utilisateurs,id_user',
            'event_id' => 'nullable|exists:evenements,id_evenement',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        // Vérifier que l'utilisateur peut envoyer un message à ce destinataire
        $receiver = Utilisateur::findOrFail($request->receiver_id);

        if (!$this->canMessageUser($user, $receiver)) {
            return back()->with('error', 'Vous ne pouvez pas envoyer de message à cet utilisateur.');
        }

        Message::create([
            'sender_id' => $user->id_user,
            'receiver_id' => $request->receiver_id,
            'event_id' => $request->event_id,
            'subject' => $request->subject,
            'content' => $request->content,
        ]);

        return redirect()->route('messages.index')->with('success', 'Message envoyé avec succès.');
    }

    public function reply(Request $request, $userId)
    {
        $user = Auth::user();

        $request->validate([
            'content' => 'required|string',
            'event_id' => 'nullable|exists:evenements,id_evenement',
        ]);

        $receiver = Utilisateur::findOrFail($userId);

        if (!$this->canMessageUser($user, $receiver)) {
            return back()->with('error', 'Vous ne pouvez pas envoyer de message à cet utilisateur.');
        }

        Message::create([
            'sender_id' => $user->id_user,
            'receiver_id' => $userId,
            'event_id' => $request->event_id,
            'subject' => 'Re: ' . ($request->subject ?? 'Conversation'),
            'content' => $request->content,
        ]);

        return back()->with('success', 'Réponse envoyée avec succès.');
    }

    private function canMessageUser($sender, $receiver)
    {
        // Les admins peuvent contacter tout le monde
        if ($sender->isAdmin()) {
            return true;
        }

        // Les organisateurs peuvent contacter les admins et autres organisateurs
        if ($sender->isOrganisateur()) {
            return $receiver->isAdmin() || $receiver->isOrganisateur();
        }

        // Les participants peuvent contacter les organisateurs
        if ($sender->role?->nom_role === 'Participant') {
            return $receiver->isOrganisateur();
        }

        return false;
    }
}
