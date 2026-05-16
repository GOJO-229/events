<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use Illuminate\Http\Request;

class StatisticsController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            $evenements = Evenement::with('inscriptions')->get();
        } else {
            $evenements = Evenement::with('inscriptions')
                ->where('id_organisateur', $user->id_user)
                ->get();
        }

        $stats = [];
        foreach ($evenements as $evenement) {
            $stats[] = [
                'titre' => $evenement->titre,
                'inscriptions' => $evenement->inscriptions->count(),
                'capacite' => $evenement->capacite,
                'statut' => $evenement->statut,
            ];
        }

        return view('dashboard.statistics.index', compact('stats'));
    }
}