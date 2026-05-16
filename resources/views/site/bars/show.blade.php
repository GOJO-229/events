@extends('site.layouts.app')

@section('title', $bar->nom)

@section('content')
    <div class="container py-5">

        <!-- Bouton retour -->
        <div class="mb-4">
            <a href="{{ route('site.bars') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Retour à la liste des bars
            </a>
        </div>

        <!-- Détails du bar -->
        <div class="card border-0 shadow-sm mb-5 rounded-4 overflow-hidden">
            @if ($bar->medias && $bar->medias->isNotEmpty())
                <div id="barCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach ($bar->medias as $key => $media)
                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                <img src="{{ $media->url }}" class="d-block w-100"
                                    alt="Image du bar {{ $bar->nom }}" style="height: 400px; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                    @if ($bar->medias->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#barCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Précédent</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#barCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Suivant</span>
                        </button>
                    @endif
                </div>
            @else
                <img src="{{ asset('images/default-bar.jpg') }}" class="w-100" style="height: 400px; object-fit: cover;"
                    alt="Image par défaut">
            @endif

            <div class="card-body">
                <h2 class="fw-bold text-primary mb-3">{{ $bar->nom }}</h2>

                <div class="row mb-3">
                    <div class="col-md-6 mb-2">
                        <i class="bi bi-geo-alt-fill text-danger"></i>
                        <strong>Adresse :</strong> {{ $bar->adresse }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <i class="bi bi-telephone-fill text-success"></i>
                        <strong>Téléphone :</strong> {{ $bar->phone ?? 'Non renseigné' }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <i class="bi bi-envelope-fill text-primary"></i>
                        <strong>Email :</strong> {{ $bar->email ?? 'Non renseigné' }}
                    </div>
                    <div class="col-md-6 mb-2">
                        <i class="bi bi-clock-fill text-warning"></i>
                        <strong>Horaires :</strong> {{ $bar->horaires ?? 'Non précisés' }}
                    </div>
                </div>

                @if ($bar->description)
                    <div class="mt-3">
                        <h5 class="fw-bold mb-2">À propos du bar :</h5>
                        <p class="text-muted text-justify">{{ $bar->description }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
