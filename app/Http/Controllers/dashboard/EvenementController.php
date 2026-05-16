<?php

namespace App\Http\Controllers\dashboard;

use App\Enums\RoleType;
use App\Http\Controllers\Controller;
use App\Mail\CommunicationEvenement;
use App\Models\Categorie;
use App\Models\Evenement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class EvenementController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $evenements = Evenement::with(['categorie', 'organisateur.personne'])->latest()->paginate(10);
        } else {
            $evenements = Evenement::with(['categorie'])
                ->where('id_organisateur', $user->id_user)
                ->latest()
                ->paginate(10);
        }

        return view('dashboard.evenements.index', compact('evenements'));
    }

    public function create()
    {
        $categories = Categorie::all();
        return view('dashboard.evenements.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $isParticipant = $user->role?->nom_role === RoleType::Participant->value;

        $validated = $request->validate([
            'titre'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'lieu'          => 'required|string|max:255',
            'capacite'      => 'nullable|integer|min:1',
            'date_debut'    => 'required|date',
            'date_fin'      => 'required|date|after_or_equal:date_debut',
            'categories'    => 'nullable|array',
            'categories.*'  => 'exists:categories,id_categorie',
            'prix'          => 'nullable|numeric|min:0',
            'statut'        => 'nullable|in:En attente,Planifié,En cours,Terminé,Annulé',
            'id_organisateur' => 'nullable|exists:utilisateurs,id_user',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Si l'utilisateur est un participant, le promouvoir automatiquement à organisateur
        if ($isParticipant) {
            $user->promoteToOrganisateur();
            $user->refresh(); // Recharger les données de l'utilisateur
        }

        // Définition de l'organisateur
        if ($user->isAdmin()) {
            // L'admin peut choisir l'organisateur
            $validated['id_organisateur'] = $validated['id_organisateur'] ?? $user->id_user;
        } else {
            // L'organisateur ne peut organiser que ses propres événements
            $validated['id_organisateur'] = $user->id_user;
        }

        // L'organisateur ne peut créer qu'en "En attente", l'admin choisit
        if ($user->isOrganisateur() && !$user->isAdmin()) {
            $validated['statut'] = 'En attente';
        } else {
            // Pour l'admin, forcer "Planifié" si pas spécifié ou vide
            $validated['statut'] = $validated['statut'] ?? 'Planifié';
        }

        $validated['prix'] = $validated['prix'] ?? 0;
        $validated['id_categorie'] = isset($validated['categories'][0]) ? $validated['categories'][0] : null;

        // Gestion de l'upload d'image
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/evenements'), $imageName);
            $validated['image'] = 'images/evenements/' . $imageName;
        }

        $evenement = Evenement::create($validated);
        if (!empty($validated['categories'])) {
            $evenement->categories()->sync($validated['categories']);
        }

        if ($user->isAdmin()) {
            $message = 'Événement créé avec succès.';
        } elseif ($isParticipant) {
            $message = 'Événement créé avec succès. Vous êtes maintenant organisateur !';
        } else {
            $message = 'Événement soumis pour validation par l\'administrateur.';
        }

        return redirect()->route('dashboard.evenements.index')->with('success', $message);
    }

    public function show(Evenement $evenement)
    {
        $this->authorizeAccess($evenement);
        $evenement->load('categorie', 'organisateur.personne', 'inscriptions');
        return view('dashboard.evenements.show', compact('evenement'));
    }

    public function edit(Evenement $evenement)
    {
        $this->authorizeAccess($evenement);
        $categories = Categorie::all();
        return view('dashboard.evenements.edit', compact('evenement', 'categories'));
    }

    public function update(Request $request, Evenement $evenement)
    {
        $this->authorizeAccess($evenement);
        $user = Auth::user();

        $validated = $request->validate([
            'titre'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'lieu'          => 'required|string|max:255',
            'capacite'      => 'nullable|integer|min:1',
            'date_debut'    => 'required|date',
            'date_fin'      => 'required|date|after_or_equal:date_debut',
            'categories'    => 'nullable|array',
            'categories.*'  => 'exists:categories,id_categorie',
            'prix'          => 'nullable|numeric|min:0',
            'statut'        => 'nullable|in:En attente,Planifié,En cours,Terminé,Annulé',
            'id_organisateur' => 'nullable|exists:utilisateurs,id_user',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // L'organisateur ne peut pas changer le statut ni l'organisateur
        if ($user->isOrganisateur()) {
            unset($validated['statut']);
            unset($validated['id_organisateur']);
        }

        // Gestion de l'upload d'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image si elle existe
            if ($evenement->image && file_exists(public_path($evenement->image))) {
                unlink(public_path($evenement->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images/evenements'), $imageName);
            $validated['image'] = 'images/evenements/' . $imageName;
        }

        $validated['prix'] = $validated['prix'] ?? 0;
        $validated['id_categorie'] = isset($validated['categories'][0]) ? $validated['categories'][0] : $evenement->id_categorie;

        $evenement->update($validated);
        if (array_key_exists('categories', $validated)) {
            $evenement->categories()->sync($validated['categories'] ?? []);
        }

        return redirect()->route('dashboard.evenements.index')->with('success', 'Événement mis à jour.');
    }

    public function destroy(Evenement $evenement)
    {
        $this->authorizeAccess($evenement);
        $evenement->delete();
        return redirect()->route('dashboard.evenements.index')->with('success', 'Événement supprimé.');
    }

    // Admin : valider un événement
    public function confirm(Evenement $evenement)
    {
        $evenement->update(['statut' => 'Planifié']);
        return redirect()->route('dashboard.evenements.index')
            ->with('success', "L'événement « {$evenement->titre} » a été validé.");
    }

    // Admin : rejeter un événement
    public function reject(Evenement $evenement)
    {
        $evenement->update(['statut' => 'Annulé']);
        return redirect()->route('dashboard.evenements.index')
            ->with('success', "L'événement « {$evenement->titre} » a été rejeté.");
    }

    // Admin : changer le statut d'un événement
    public function updateStatus(Request $request, Evenement $evenement)
    {
        $request->validate([
            'statut' => 'required|in:En attente,Planifié,En cours,Terminé,Annulé',
        ]);

        $ancienStatut = $evenement->statut;
        $evenement->update(['statut' => $request->statut]);

        return redirect()->route('dashboard.evenements.index')
            ->with('success', "Statut de l'événement « {$evenement->titre} » changé de « {$ancienStatut} » à « {$request->statut} ».");
    }

    // Vérifie que l'organisateur accède seulement à ses propres événements
    private function authorizeAccess(Evenement $evenement): void
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return;
        }
        if ($evenement->id_organisateur !== $user->id_user) {
            abort(403, 'Vous ne pouvez accéder qu\'à vos propres événements.');
        }
    }

    // Organisateur : envoyer un email aux inscrits
    public function sendEmail(Request $request, Evenement $evenement)
    {
        $this->authorizeAccess($evenement);
        abort_unless(auth()->user()->canSendEmails(), 403, 'Accès réservé aux organisateurs.');

        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Récupérer les emails des inscrits
        $emails = $evenement->inscriptions()
            ->with('participant.utilisateur')
            ->get()
            ->pluck('participant.utilisateur.email')
            ->filter()
            ->unique();

        // Envoyer l'email à chaque inscrit
        foreach ($emails as $email) {
            Mail::to($email)->send(new CommunicationEvenement(
                $request->subject,
                $request->message,
                $evenement
            ));
        }

        return back()->with('success', 'Email envoyé à ' . $emails->count() . ' participant(s).');
    }
}
