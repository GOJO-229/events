<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use App\Models\Evenement;

class HomeController extends Controller
{
    public function index()
    {
        $evenements = Evenement::with('categorie')->where('statut', 'Planifié')->latest('date_debut')->limit(4)->get();

        return view('site.home', compact('evenements'));
    }

    // public function bars()
    // {
    //     $bars = Bar::with('medias')->get();
    //     return view('site.bars.index', compact('bars'));
    // }

    // public function evenements()
    // {
    //     $evenements = Evenement::get();
    //     return view('site.evenements.index', compact('evenements'));
    // }

    public function about()
    {
        return view('site.about');
    }


}
