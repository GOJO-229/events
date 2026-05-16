@extends('dashboard.master')

@section('title', 'Détail utilisateur')

@section('content')
<div class="main-content">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h4>Profil</h4>
                            <div class="card-header-action">
                                <a href="{{ route('dashboard.utilisateurs.index') }}" class="btn btn-secondary btn-sm">
                                    <i class="bi bi-arrow-left"></i> Retour
                                </a>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <div class="rounded-circle bg-primary d-inline-flex align-items-center justify-content-center mb-3"
                                 style="width:80px;height:80px;">
                                <span class="text-white" style="font-size:2rem;">
                                    {{ strtoupper(substr($utilisateur->personne?->prenom ?? 'U', 0, 1)) }}
                                </span>
                            </div>
                            <h5>{{ $utilisateur->personne?->prenom }} {{ $utilisateur->personne?->nom }}</h5>
                            <p class="text-muted">{{ $utilisateur->email }}</p>
                            <span class="badge {{ $utilisateur->isAdmin() ? 'badge-danger' : 'badge-primary' }} mb-2">
                                {{ $utilisateur->role?->nom_role ?? '—' }}
                            </span>
                            <p class="text-muted small">Tél : {{ $utilisateur->tel ?? '—' }}</p>
                            <p class="text-muted small">Inscrit le {{ $utilisateur->created_at->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4>Inscriptions aux événements</h4>
                        </div>
                        <div class="card-body">
                            @if($utilisateur->participant && $utilisateur->participant->inscriptions->isNotEmpty())
                                <div class="table-responsive">
                                    <table class="table table-sm table-striped">
                                        <thead>
                                            <tr>
                                                <th>Événement</th>
                                                <th>Date inscription</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($utilisateur->participant->inscriptions as $inscription)
                                                <tr>
                                                    <td>{{ $inscription->evenement?->titre ?? '—' }}</td>
                                                    <td>{{ $inscription->date_inscription->format('d/m/Y') }}</td>
                                                    <td>
                                                        <span class="badge
                                                            @if($inscription->statut === 'Confirmée') badge-success
                                                            @elseif($inscription->statut === 'Annulée') badge-danger
                                                            @else badge-warning
                                                            @endif">
                                                            {{ $inscription->statut }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-muted">Aucune inscription.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
