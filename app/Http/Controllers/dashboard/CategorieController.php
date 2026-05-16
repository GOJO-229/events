<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Accès réservé aux administrateurs.');
        
        $categories = Categorie::withCount('evenements')->latest()->paginate(10);
        return view('dashboard.categories.index', compact('categories'));
    }

    public function create()
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Accès réservé aux administrateurs.');
        
        return view('dashboard.categories.create');
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Accès réservé aux administrateurs.');
        
        $validated = $request->validate([
            'libelle'     => 'required|string|max:255|unique:categories,libelle',
            'description' => 'nullable|string',
        ]);

        Categorie::create($validated);

        return redirect()->route('dashboard.categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    public function edit(Categorie $categorie)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Accès réservé aux administrateurs.');
        
        return view('dashboard.categories.edit', compact('categorie'));
    }

    public function update(Request $request, Categorie $categorie)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Accès réservé aux administrateurs.');
        
        $validated = $request->validate([
            'libelle'     => 'required|string|max:255|unique:categories,libelle,' . $categorie->id_categorie . ',id_categorie',
            'description' => 'nullable|string',
        ]);

        $categorie->update($validated);

        return redirect()->route('dashboard.categories.index')
            ->with('success', 'Catégorie mise à jour.');
    }

    public function destroy(Categorie $categorie)
    {
        abort_unless(auth()->user()->isAdmin(), 403, 'Accès réservé aux administrateurs.');
        
        if ($categorie->evenements()->exists()) {
            return back()->with('error', 'Impossible de supprimer une catégorie liée à des événements.');
        }

        $categorie->delete();

        return redirect()->route('dashboard.categories.index')
            ->with('success', 'Catégorie supprimée.');
    }
}
