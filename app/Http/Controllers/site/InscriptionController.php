<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Mail\InscriptionConfirmee;
use App\Models\Evenement;
use App\Models\Inscription;
use App\Models\Notification;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class InscriptionController extends Controller
{
    /**
     * S'inscrire à un événement.
     */
    public function store(Request $request, $id)
    {
        $evenement = Evenement::with('inscriptions')->findOrFail($id);
        $user = Auth::user();

        // Crée automatiquement le Participant si l'utilisateur n'en a pas encore
        $participant = $user->participant ?? Participant::create(['id_user' => $user->id_user]);

        // Vérifie que l'événement est ouvert aux inscriptions
        if ($evenement->statut !== 'Planifié') {
            return back()->with('error', 'Les inscriptions ne sont pas ouvertes pour cet événement.');
        }

        // Vérifie si déjà inscrit
        $dejaInscrit = $participant->inscriptions()->where('id_evenement', $id)->exists();
        if ($dejaInscrit) {
            return back()->with('error', 'Vous êtes déjà inscrit à cet événement.');
        }

        // Vérifie la capacité
        $inscritsCount = $evenement->inscriptions()->whereIn('statut', ['En attente', 'Confirmée', 'En attente de paiement'])->count();
        if ($evenement->capacite && $inscritsCount >= $evenement->capacite) {
            return back()->with('error', 'Cet événement est complet.');
        }

        $statut = $evenement->prix > 0 ? 'En attente de paiement' : 'Confirmée';

        $inscription = Inscription::create([
            'date_inscription' => now(),
            'statut'           => $statut,
            'id_participant'   => $participant->id_participant,
            'id_evenement'     => $evenement->id_evenement,
            'qr_token'         => Str::uuid(),
            'expires_at'       => $evenement->date_fin,
        ]);

        // Création de notification en application
        Notification::create([
            'user_id' => $user->id_user,
            'type'    => 'inscription',
            'message' => $evenement->prix > 0 ? 'Votre inscription est en attente de paiement pour "' . $evenement->titre . '".' : 'Votre inscription à "' . $evenement->titre . '" a bien été confirmée.',
            'data'    => ['evenement_id' => $evenement->id_evenement, 'inscription_id' => $inscription->id_inscription],
        ]);

        // Envoi de l'email de confirmation
        $evenement->load('categorie');
        Mail::to($user->email)->send(new InscriptionConfirmee($user, $evenement, $inscription));

        return back()->with('success', 'Inscription enregistrée ! Un email de confirmation vous a été envoyé.');
    }

    /**
     * Se désinscrire d'un événement.
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $participant = $user->participant;

        if ($participant) {
            $participant->inscriptions()->where('id_evenement', $id)->delete();
        }

        return back()->with('success', 'Désinscription effectuée.');
    }

    /**
     * Mes inscriptions.
     */
    public function mesInscriptions()
    {
        $participant = Auth::user()->participant;

        $inscriptions = $participant
            ? $participant->inscriptions()->with('evenement.categorie')->latest('date_inscription')->get()
            : collect();

        return view('site.mes-inscriptions', compact('inscriptions'));
    }

    /**
     * Afficher le billet pour une inscription.
     */
    public function downloadQR($id)
    {
        $user = Auth::user();
        abort_unless($user->canDownloadQR(), 403, 'Accès réservé aux participants.');

        $participant = $user->participant;
        $inscription = $participant->inscriptions()->where('id_evenement', $id)->firstOrFail();

        $inscription->load('evenement');
        $qrSvg = QrCode::size(260)->generate($inscription->qr_token);

        return view('site.billet', compact('inscription', 'user', 'qrSvg'));
    }

    /**
     * Voir les autres participants à un événement (réseau).
     */
    public function network($id)
    {
        $user = Auth::user();
        abort_unless($user->canNetworkWithParticipants(), 403, 'Accès réservé aux participants.');

        $participant = $user->participant;
        // Vérifier que l'utilisateur est inscrit à cet événement
        $isInscrit = $participant->inscriptions()->where('id_evenement', $id)->exists();
        if (!$isInscrit) {
            abort(403, 'Vous devez être inscrit à cet événement pour voir les autres participants.');
        }

        $evenement = Evenement::findOrFail($id);
        // Récupérer les autres participants inscrits
        $autresParticipants = $evenement->inscriptions()
            ->with('participant.utilisateur.personne')
            ->where('id_participant', '!=', $participant->id_participant)
            ->get()
            ->map(function ($inscription) {
                return $inscription->participant->utilisateur->personne;
            });

        return view('site.network', compact('evenement', 'autresParticipants'));
    }
}
