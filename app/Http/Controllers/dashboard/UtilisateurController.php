<?php

namespace App\Http\Controllers\dashboard;

use App\Enums\RoleType;
use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Utilisateur;
use Illuminate\Http\Request;

class UtilisateurController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->canManageAllUserRoles(), 403, 'Accès réservé aux administrateurs.');

        $filterRole = $request->query('role');

        $utilisateurs = Utilisateur::with('personne', 'role')
            ->when($filterRole === 'participant', fn($query) => $query->whereHas('role', fn($q) => $q->where('nom_role', RoleType::Participant->value)))
            ->when($filterRole === 'organisateur', fn($query) => $query->whereHas('role', fn($q) => $q->where('nom_role', RoleType::Organisateur->value)))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('dashboard.users.index', compact('utilisateurs', 'filterRole'));
    }

    public function show(Utilisateur $utilisateur)
    {
        abort_unless(auth()->user()->canManageAllUserRoles(), 403, 'Accès réservé aux administrateurs.');

        $utilisateur->load('personne', 'role', 'participant.inscriptions.evenement');
        return view('dashboard.users.show', compact('utilisateur'));
    }

    public function edit(Utilisateur $utilisateur)
    {
        abort_unless(auth()->user()->canManageAllUserRoles(), 403, 'Accès réservé aux administrateurs.');

        $roles = Role::all();
        return view('dashboard.users.edit', compact('utilisateur', 'roles'));
    }

    public function update(Request $request, Utilisateur $utilisateur)
    {
        abort_unless(auth()->user()->canManageAllUserRoles(), 403, 'Accès réservé aux administrateurs.');

        $validated = $request->validate([
            'id_role' => 'required|exists:roles,id_role',
        ]);

        $utilisateur->update($validated);

        return redirect()->route('dashboard.utilisateurs.index')
            ->with('success', 'Rôle mis à jour.');
    }

    public function destroy(Utilisateur $utilisateur)
    {
        abort_unless(auth()->user()->canManageAllUserRoles(), 403, 'Accès réservé aux administrateurs.');

        if ($utilisateur->personne) {
            $utilisateur->personne()->delete();
        }

        $utilisateur->delete();

        return redirect()->route('dashboard.utilisateurs.index')
            ->with('success', 'Utilisateur supprimé.');
    }
}
