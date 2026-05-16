<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use Illuminate\Support\Facades\Auth;

class EvenementsController extends Controller
{
    public function index()
    {
        $evenements = Evenement::with('categorie')->where('statut', 'Planifié')->latest('date_debut')->paginate(10);
        return view('site.evenements.index', compact('evenements'));
    }

    public function show($id)
    {
        $evenement = Evenement::with('categorie')->findOrFail($id);

        $recents = Evenement::where('id_evenement', '!=', $id)
                        ->orderBy('date_debut', 'desc')
                        ->take(4)
                        ->get();

        $dejaInscrit = false;
        $placesRestantes = null;

        if (Auth::check()) {
            $participant = Auth::user()->participant;
            if ($participant) {
                $dejaInscrit = $participant->inscriptions()->where('id_evenement', $id)->exists();
            }
        }

        if ($evenement->capacite) {
            $inscritsCount = $evenement->inscriptions()->whereIn('statut', ['En attente', 'Confirmée'])->count();
            $placesRestantes = max(0, $evenement->capacite - $inscritsCount);
        }

        return view('site.evenements.show', compact('evenement', 'recents', 'dejaInscrit', 'placesRestantes'));
    }

    public function search()
    {
        $query = request('q');
        $categorie = request('categorie');
        $statut = request('statut', 'Planifié');

        $evenements = Evenement::with('categorie')
            ->where('statut', $statut)
            ->where(function ($q) use ($query) {
                $q->where('titre', 'LIKE', '%' . $query . '%')
                  ->orWhere('description', 'LIKE', '%' . $query . '%')
                  ->orWhere('lieu', 'LIKE', '%' . $query . '%');
            })
            ->when($categorie, function ($q) use ($categorie) {
                return $q->where('categorie', $categorie);
            })
            ->latest('date_debut')
            ->paginate(10)
            ->appends(request()->query());

        return view('site.evenements.search', compact('evenements', 'query', 'categorie', 'statut'));
    }
}
