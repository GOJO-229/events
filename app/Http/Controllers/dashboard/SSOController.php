<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SSOController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->canConfigureSSO(), 403, 'Accès réservé aux administrateurs.');

        // Lire la configuration sauvegardée
        $config = [];
        if (Storage::exists('sso-config.json')) {
            $config = json_decode(Storage::get('sso-config.json'), true);
        }

        $ssoConfigs = [
            'google' => (!empty($config['google']['client_id'])) ? 'Configuré' : 'Non configuré',
            'microsoft' => (!empty($config['microsoft']['client_id'])) ? 'Configuré' : 'Non configuré',
        ];

        return view('dashboard.sso.index', compact('ssoConfigs', 'config'));
    }

    public function update(Request $request)
    {
        abort_unless(auth()->user()->canConfigureSSO(), 403, 'Accès réservé aux administrateurs.');

        $request->validate([
            'google_client_id' => 'nullable|string',
            'google_client_secret' => 'nullable|string',
            'microsoft_client_id' => 'nullable|string',
            'microsoft_client_secret' => 'nullable|string',
            'microsoft_tenant_id' => 'nullable|string',
        ]);

        // Pour une vraie implémentation, il faudrait modifier config/services.php
        // ou utiliser un système de configuration dynamique en base de données

        // Simulation : on pourrait sauvegarder dans un fichier JSON ou base de données
        $config = [
            'google' => [
                'client_id' => $request->google_client_id,
                'client_secret' => $request->google_client_secret,
            ],
            'microsoft' => [
                'client_id' => $request->microsoft_client_id,
                'client_secret' => $request->microsoft_client_secret,
                'tenant_id' => $request->microsoft_tenant_id,
            ],
        ];

        // Sauvegarder dans storage (exemple)
        Storage::put('sso-config.json', json_encode($config));

        return redirect()->route('dashboard.sso.index')->with('success', 'Configuration SSO sauvegardée.');
    }
}