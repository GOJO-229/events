<?php

namespace App\Http\Controllers\site;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    public function index()
    {
        // Vérifier que l'utilisateur est organisateur ou admin
        if (!auth()->user()->hasDashboardAccess()) {
            abort(403, 'Accès réservé aux organisateurs.');
        }

        return view('site.assistant');
    }
}