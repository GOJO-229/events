@extends('dashboard.master')

@section('title', 'Tableau de bord')

@section('content')

{{-- Stats --}}
<div class="row g-3 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-bg-2">
            <div>
                <div class="stat-card-value">{{ $evenements_count }}</div>
                <div class="stat-card-label">Événements</div>
            </div>
            <i class="bi bi-calendar-event stat-card-icon"></i>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-bg-3">
            <div>
                <div class="stat-card-value">{{ $inscriptions_count }}</div>
                <div class="stat-card-label">Inscriptions</div>
            </div>
            <i class="bi bi-person-check stat-card-icon"></i>
        </div>
    </div>

    @if(auth()->user()->isAdmin())
    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-bg-1">
            <div>
                <div class="stat-card-value">{{ $categories_count }}</div>
                <div class="stat-card-label">Catégories</div>
            </div>
            <i class="bi bi-tag stat-card-icon"></i>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="stat-card stat-bg-4">
            <div>
                <div class="stat-card-value">{{ $utilisateurs_count }}</div>
                <div class="stat-card-label">Utilisateurs</div>
            </div>
            <i class="bi bi-people stat-card-icon"></i>
        </div>
    </div>
    @endif

</div>

{{-- Alerte événements en attente --}}
@if($pending_count > 0)
<div class="alert alert-warning d-flex align-items-center gap-3 mb-4 shadow-sm border-0 rounded-3">
    <i class="bi bi-exclamation-triangle-fill fs-4 flex-shrink-0"></i>
    <div class="flex-grow-1">
        <strong>
            @if(auth()->user()->isAdmin())
                {{ $pending_count }} événement{{ $pending_count > 1 ? 's' : '' }} en attente de validation
            @else
                {{ $pending_count }} de vos soumissions en attente d'approbation
            @endif
        </strong>
    </div>
    <a href="{{ route('dashboard.evenements.index') }}" class="btn btn-sm btn-warning flex-shrink-0">
        Voir <i class="bi bi-arrow-right ms-1"></i>
    </a>
</div>
@endif

{{-- Liens rapides --}}
<div class="row g-3">
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h4><i class="bi bi-calendar-event me-2 text-primary"></i>Événements</h4>
                <a href="{{ route('dashboard.evenements.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus"></i> Nouveau
                </a>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">Gérez vos événements, suivez les inscriptions et validez les soumissions.</p>
                <a href="{{ route('dashboard.evenements.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-list-ul me-1"></i> Voir tous les événements
                </a>
            </div>
        </div>
    </div>

    @if(auth()->user()->isAdmin())
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                <h4><i class="bi bi-people me-2 text-success"></i>Utilisateurs</h4>
                <a href="{{ route('dashboard.utilisateurs.index') }}" class="btn btn-sm btn-outline-secondary btn-sm">
                    Voir tous
                </a>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">Consultez et gérez les comptes utilisateurs et leurs rôles.</p>
                <a href="{{ route('dashboard.categories.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-tag me-1"></i> Gérer les catégories
                </a>
            </div>
        </div>
    </div>
    @endif
</div>

@endsection
