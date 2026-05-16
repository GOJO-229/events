@extends('site.layouts.app')

@section('title', 'Messagerie - Itelo Events')

@section('content')
<div class="container-lg py-4" style="margin-top: 42px; padding-top: 20px;">
    <div class="row align-items-center mb-5">
        <div class="col">
            <h1 class="h3 fw-bold mb-2">Messagerie</h1>
            <p class="text-muted mb-0">Organisez vos conversations avec les organisateurs et participants.</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('messages.create') }}" class="btn btn-primary btn-lg">
                <i class="bi bi-envelope-plus me-2"></i> Nouveau message
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($conversations->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-envelope-paper text-secondary" style="font-size: 3rem; display: block; margin-bottom: 1rem;"></i>
                <h2 class="h5 mb-2">Aucune conversation</h2>
                <p class="text-muted mb-4">Vous n'avez pas encore d'échanges. Commencez une nouvelle conversation !</p>
                <a href="{{ route('messages.create') }}" class="btn btn-primary">
                    <i class="bi bi-envelope-plus me-1"></i> Nouveau message
                </a>
            </div>
        </div>
    @else
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">{{ $conversations->count() }} conversation{{ $conversations->count() > 1 ? 's' : '' }}</h5>
                <a href="{{ route('messages.create') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-plus-lg"></i>
                </a>
            </div>
            <div class="list-group list-group-flush">
                @foreach($conversations as $conversation)
                    <a href="{{ route('messages.show', $conversation['user']->id_user) }}" 
                       class="list-group-item list-group-item-action px-3 px-md-4 py-3 py-md-4 border-bottom">
                        <div class="row align-items-center g-3">
                            <div class="col-auto">
                                <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-size: 0.9rem;">
                                    <strong>{{ strtoupper(substr($conversation['user']->personne->prenom, 0, 1) . substr($conversation['user']->personne->nom, 0, 1)) }}</strong>
                                </div>
                            </div>
                            <div class="col">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1 fw-semibold">{{ $conversation['user']->personne->prenom }} {{ $conversation['user']->personne->nom }}</h6>
                                        <small class="text-muted d-block mb-2">{{ $conversation['user']->role->nom_role }}</small>
                                        <small class="text-muted">{{ Str::limit($conversation['latest_message']->subject, 50) }}</small>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted d-block">{{ $conversation['latest_message']->created_at->diffForHumans() }}</small>
                                        @if($conversation['unread_count'] > 0)
                                            <span class="badge bg-primary mt-1">{{ $conversation['unread_count'] }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection