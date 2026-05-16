<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use App\Models\Evenement;
use App\Models\Inscription;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $evenements_count    = Evenement::count();
            $utilisateurs_count  = Utilisateur::count();
            $inscriptions_count  = Inscription::count();
            $categories_count    = Categorie::count();
            $pending_count       = Evenement::where('statut', 'En attente')->count();

            return view('dashboard.index', compact(
                'categories_count',
                'evenements_count',
                'utilisateurs_count',
                'inscriptions_count',
                'pending_count'
            ));
        }

        // Organisateur : stats sur ses propres événements
        $evenements_count   = Evenement::where('id_organisateur', $user->id_user)->count();
        $pending_count      = Evenement::where('id_organisateur', $user->id_user)->where('statut', 'En attente')->count();
        $inscriptions_count = Inscription::whereHas('evenement', fn($q) => $q->where('id_organisateur', $user->id_user))->count();

        $categories_count   = 0;
        $utilisateurs_count = 0;

        return view('dashboard.index', compact(
            'categories_count',
            'evenements_count',
            'utilisateurs_count',
            'inscriptions_count',
            'pending_count'
        ));
    }
}
