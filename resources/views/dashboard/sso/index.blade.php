@extends('dashboard.master')

@section('title', 'Configuration SSO')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div>
                        <h1 class="h3 mb-2">Configuration SSO</h1>
                        <p class="text-muted mb-0">Gérez les intégrations SSO pour Google OAuth et Microsoft Entra ID depuis le tableau de bord.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge bg-{{ $ssoConfigs['google'] === 'actif' ? 'success' : 'secondary' }}">Google : {{ ucfirst($ssoConfigs['google'] === 'actif' ? 'actif' : 'inactif') }}</span>
                        <span class="badge bg-{{ $ssoConfigs['microsoft'] === 'actif' ? 'info' : 'secondary' }}">Microsoft : {{ ucfirst($ssoConfigs['microsoft'] === 'actif' ? 'actif' : 'inactif') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('dashboard.sso.update') }}">
        @csrf

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="h5 mb-1">Google OAuth</h2>
                            <small class="text-muted">Connexion via compte Google</small>
                        </div>
                        <span class="badge bg-{{ $ssoConfigs['google'] === 'actif' ? 'success' : 'secondary' }} text-uppercase">{{ $ssoConfigs['google'] === 'actif' ? 'Activé' : 'Désactivé' }}</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Client ID</label>
                            <input type="text" name="google_client_id" class="form-control form-control-lg" value="{{ $config['google']['client_id'] ?? '' }}" placeholder="Saisir le client ID">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Client Secret</label>
                            <input type="password" name="google_client_secret" class="form-control form-control-lg" value="{{ $config['google']['client_secret'] ?? '' }}" placeholder="Saisir le secret client">
                        </div>
                        <div class="alert alert-info small mb-0">
                            Utilisez les informations d'identification fournies par la console Google Cloud. Le secret est masqué pour la sécurité.
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="h5 mb-1">Microsoft Entra ID</h2>
                            <small class="text-muted">Connexion via compte Microsoft</small>
                        </div>
                        <span class="badge bg-{{ $ssoConfigs['microsoft'] === 'actif' ? 'info' : 'secondary' }} text-uppercase">{{ $ssoConfigs['microsoft'] === 'actif' ? 'Activé' : 'Désactivé' }}</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Client ID</label>
                            <input type="text" name="microsoft_client_id" class="form-control form-control-lg" value="{{ $config['microsoft']['client_id'] ?? '' }}" placeholder="Saisir le client ID">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Client Secret</label>
                            <input type="password" name="microsoft_client_secret" class="form-control form-control-lg" value="{{ $config['microsoft']['client_secret'] ?? '' }}" placeholder="Saisir le secret client">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tenant ID</label>
                            <input type="text" name="microsoft_tenant_id" class="form-control form-control-lg" value="{{ $config['microsoft']['tenant_id'] ?? '' }}" placeholder="Saisir l'ID du tenant">
                        </div>
                        <div class="alert alert-info small mb-0">
                            Vérifiez les paramètres dans le portail Microsoft Entra ID pour garantir l'accès SSO correct.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-primary btn-lg px-4">Sauvegarder la configuration</button>
        </div>
    </form>

    <style>
        .form-label { font-weight: 600; }
        .card-header small { color: #6c757d; }
        .card-header .badge { min-width: 96px; }
    </style>
</div>
@endsection