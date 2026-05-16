@extends('dashboard.master')

@section('title', 'Logs d\'Audit')

@section('breadcrumb')
<li class="breadcrumb-item active" aria-current="page">Logs d'audit</li>
@endsection

@section('content')
<div class="container-fluid p-0">
    <div class="mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <h1 class="h3 mb-1">Logs d'audit</h1>
                <p class="text-muted mb-0">Historique complet de toutes les actions effectuées dans le système.</p>
            </div>
            <div>
                <button class="btn btn-outline-secondary btn-sm">Exporter</button>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card audit-summary-card bg-primary text-white h-100 border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="mb-1">3 847</h2>
                            <p class="mb-0 opacity-75">Actions aujourd'hui</p>
                        </div>
                        <div class="display-6 opacity-75"><i class="bi bi-clipboard-check"></i></div>
                    </div>
                    <small>Suivi en temps réel des activités administratives et système.</small>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card audit-summary-card bg-dark text-white h-100 border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="mb-1">12</h2>
                            <p class="mb-0 opacity-75">Alertes critiques</p>
                        </div>
                        <div class="display-6 opacity-75"><i class="bi bi-exclamation-triangle"></i></div>
                    </div>
                    <small>Vérifiez immédiatement les erreurs et accès non autorisés.</small>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card audit-summary-card bg-white h-100 border shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="mb-1">2</h2>
                            <p class="mb-0 text-muted">Rôles actifs</p>
                        </div>
                        <div class="display-6 text-muted opacity-50"><i class="bi bi-people"></i></div>
                    </div>
                    <small class="text-muted">Administrateurs, organisateurs et participants.</small>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card audit-summary-card bg-white h-100 border shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h2 class="mb-1">20</h2>
                            <p class="mb-0 text-muted">Niveaux d'événements</p>
                        </div>
                        <div class="display-6 text-muted opacity-50"><i class="bi bi-list-check"></i></div>
                    </div>
                    <small class="text-muted">Filtrage par catégorie, gravité et utilisateur.</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row gy-3 gx-3 align-items-end audit-filters mb-4">
                <div class="col-lg-5">
                    <label class="form-label text-muted small">Recherche</label>
                    <input type="search" class="form-control" placeholder="Rechercher utilisateur, action, IP...">
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label class="form-label text-muted small">Type</label>
                    <select class="form-select">
                        <option selected>Toutes les actions</option>
                        <option value="connexion">Connexion</option>
                        <option value="export">Export</option>
                        <option value="modification">Modification</option>
                    </select>
                </div>
                <div class="col-sm-6 col-lg-2">
                    <label class="form-label text-muted small">Rôle</label>
                    <select class="form-select">
                        <option selected>Tous les rôles</option>
                        <option>Admin</option>
                        <option>Organisateur</option>
                        <option>Participant</option>
                    </select>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <label class="form-label text-muted small">Période</label>
                    <select class="form-select">
                        <option selected>Aujourd'hui</option>
                        <option>Cette semaine</option>
                        <option>Ce mois</option>
                        <option>Personnalisé</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="badge bg-primary audit-badge">Aujourd'hui</span>
                    <span class="badge bg-success audit-badge">Admin</span>
                    <span class="badge bg-danger audit-badge">Critique</span>
                    <span class="badge bg-secondary audit-badge">Tous les niveaux</span>
                    <a href="#" class="text-primary small text-decoration-none">Tout effacer</a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table audit-table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="border-top-0">Horodatage</th>
                            <th class="border-top-0">Action</th>
                            <th class="border-top-0">Utilisateur</th>
                            <th class="border-top-0">Rôle</th>
                            <th class="border-top-0">IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            @php
                                $parts = preg_split('/\s+/', trim($log), 5);
                                $timestamp = $parts[0] ?? '';
                                if (isset($parts[1])) {
                                    $timestamp .= ' ' . $parts[1];
                                }
                                $message = $parts[4] ?? ($parts[3] ?? $log);
                                $userLabel = preg_match('/\b(user|utilisateur|admin|prof|stud|etudiant)/i', $log) ? ucfirst($parts[2] ?? 'Inconnu') : 'Inconnu';
                            @endphp
                            <tr class="audit-line">
                                <td class="text-muted small">{{ $timestamp }}</td>
                                <td><div class="text-truncate" style="max-width: 320px;">{{ \Illuminate\Support\Str::limit($message, 90) }}</div></td>
                                <td>{{ $userLabel }}</td>
                                <td><span class="badge bg-secondary">{{ preg_match('/\badmin\b/i', $log) ? 'Admin' : 'Système' }}</span></td>
                                <td class="text-muted small">{{ preg_match('/\b\d{1,3}(?:\.\d{1,3}){3}\b/', $log, $ip) ? $ip[0] : '—' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">Aucun log trouvé.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4">
                <div class="text-muted small">{{ count($logs) }} entrées</div>
                <nav aria-label="Pagination">
                    <ul class="pagination pagination-sm mb-0">
                        <li class="page-item disabled"><a class="page-link" href="#">Préc.</a></li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item"><a class="page-link" href="#">Suiv.</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>

<style>
    .audit-summary-card { min-height: 150px; border-radius: 1rem; }
    .audit-filters .form-control,
    .audit-filters .form-select { background: #f8f9fc; border: 1px solid #e4e7ef; }
    .audit-filters .form-control:focus,
    .audit-filters .form-select:focus { box-shadow: 0 0 0 0.15rem rgba(59, 130, 246, 0.25); }
    .audit-badge { font-size: .75rem; padding: .45rem .75rem; border-radius: 999px; }
    .audit-table th { font-size: .82rem; letter-spacing: .03em; text-transform: uppercase; }
    .audit-table tbody tr { transition: background .2s ease, transform .2s ease; }
    .audit-line:hover { background: #f7f9fc; transform: translateY(-1px); }
    .audit-line td { vertical-align: middle; }
    .table-responsive { min-height: 300px; }
</style>
@endsection