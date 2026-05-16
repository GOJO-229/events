@extends('site.layouts.app')

@section('title', 'Bars partenaires')

@section('content')
    <div class="container py-5">

        <!-- En-tête -->
        <div class="text-center mb-5">
            <h1 class="fw-bold text-primary">Nos Bars Partenaires</h1>
            <p class="text-muted">
                Découvrez les meilleurs bars partenaires où se déroulent nos événements exclusifs.
            </p>
        </div>

        @if ($bars->count() > 0)
            <!-- Liste des bars -->
            <div class="row g-4">
                @forelse ($bars as $bar)
                    <div class="col-md-4 col-sm-6">
                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden">
                            @if ($bar->medias && $bar->medias->count() > 0)
                                <img src="{{ Storage::url($madia->url)}}" class="card-img-top"
                                    alt="Image du bar {{ $bar->nom }}" style="height: 230px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/default-bar.jpg') }}" class="card-img-top" alt="Image par défaut"
                                    style="height: 230px; object-fit: cover;">
                            @endif

                            <div class="card-body">
                                <h5 class="card-title fw-bold text-dark">{{ $bar->nom }}</h5>
                                <p class="card-text text-muted mb-2">
                                    <i class="bi bi-geo-alt-fill text-danger"></i> {{ $bar->adresse }}
                                </p>

                                @if ($bar->description)
                                    <p class="card-text small">{{ Str::limit($bar->description, 100) }}</p>
                                @endif

                                <a href="{{ route('site.bars.show', $bar->id) }}"
                                    class="btn btn-outline-primary w-100 mt-2">
                                    Voir les détails
                                </a>
                            </div>

                            <div class="card-footer bg-white border-0">
                                @if ($bars->phone)
                                    <small class="text-muted d-block">
                                        <i class="bi bi-telephone-fill"></i> {{ $bars->phone }}
                                    </small>
                                @endif
                                @if ($bars->email)
                                    <small class="text-muted d-block">
                                        <i class="bi bi-envelope-fill"></i> {{ $bars->email }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center mt-5">
                        <p class="text-muted fs-5">Aucun bar n’est disponible pour le moment.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center">
                {{ $bars->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <img src="{{ asset('images/empty-events.svg') }}" alt="Aucun événement" width="180" class="mb-3">
                <h5 class="text-muted">Aucun Bar trouvé pour le moment.</h5>
            </div>
        @endif

    </div>
@endsection
