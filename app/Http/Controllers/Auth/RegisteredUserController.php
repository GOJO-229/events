<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use App\Models\Personne;
use App\Models\Role;
use App\Models\Participant;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.Utilisateur::class],
            'tel' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $utilisateur = DB::transaction(function () use ($request) {
            // 1. Create Personne
            $personne = Personne::create([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
            ]);

            // 2. Identify Default Role
            // If no admin exists yet, make this user admin
            $hasAdmin = Utilisateur::whereHas('role', fn($q) => $q->where('nom_role', 'Administrateur'))->exists();
            $roleName = $hasAdmin ? 'Participant' : 'Administrateur';
            $role = Role::firstOrCreate(['nom_role' => $roleName]);

            // 3. Create Utilisateur
            $utilisateur = Utilisateur::create([
                'email' => $request->email,
                'mot_de_passe' => Hash::make($request->password),
                'tel' => $request->tel,
                'id_personne' => $personne->id_personne,
                'id_role' => $role->id_role,
            ]);

            // 4. Create Participant entry if not admin
            if ($roleName !== 'Administrateur') {
                Participant::create([
                    'id_user' => $utilisateur->id_user,
                ]);
            }

            return $utilisateur;
        });

        event(new Registered($utilisateur));

        Auth::login($utilisateur);

        return redirect(route('home'));
    }
}
