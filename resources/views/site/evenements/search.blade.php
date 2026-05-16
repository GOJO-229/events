@extends('site.layouts.app')

@section('title', 'Résultats de recherche - Itelo Events')

@section('hero')

<section class="hero-section search-hero-section hero-50 d-flex justify-content-center align-items-center" id="section_1">

    <div class="hero-background" id="heroBackground">
        @foreach($heroBackgroundImages as $index => $background)
            <div class="hero-background-slide{{ $index === 0 ? ' active' : '' }}" style="background-image:url('{{ $background }}')"></div>
        @endforeach
    </div>

    <div class="section-overlay"></div>

    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-12">
                <h1 class="cd-headline rotate-1 text-white mb-4 pb-2">
                    <span>Résultats</span>
                    <span class="cd-words-wrapper">
                        <b class="is-visible">de recherche</b>
                        <b>des événements</b>
                        <b>trouvés</b>
                    </span>
                </h1>
                @if($query)
                    <p class="text-white lead">Recherche pour : <strong>{{ $query }}</strong></p>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
<section class="events-section events-listing-section section-bg section-padding" id="section_2">
    <div class="container">
        <div class="row">

            <div class="col-lg-12 col-12 mb-3">
                <h2>Résultats de recherche
                    <small class="fs-6 text-muted ms-2">({{ $evenements->total() }} résultat{{ $evenements->total() > 1 ? 's' : '' }})</small>
                </h2>

                <div class="mt-4 mb-4">
                    <a href="{{ route('site.evenements') }}" class="btn btn-outline-secondary btn-sm me-2">Tous les événements</a>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">Accueil</a>
                </div>
            </div>

            @forelse($evenements as $i => $evenement)
            <div class="row custom-block {{ $i % 2 === 1 ? 'custom-block-bg' : '' }} mb-3">
                <div class="col-lg-2 col-md-4 col-12 order-2 order-md-0 order-lg-0">
                    <div class="custom-block-date-wrap d-flex d-lg-block d-md-block align-items-center mt-3 mt-lg-0 mt-md-0">
                        <h6 class="custom-block-date mb-lg-1 mb-0 me-3 me-lg-0 me-md-0">
                            {{ $evenement->date_debut->format('d') }}
                        </h6>
                        <strong class="text-white">{{ $evenement->date_debut->translatedFormat('M Y') }}</strong>
                    </div>
                </div>

                <div class="col-lg-4 col-md-8 col-12 order-1 order-lg-0">
                    <div class="custom-block-image-wrap">
                        <a href="{{ route('site.evenements.show', $evenement->id_evenement) }}">
                            <img src="{{ $evenement->image_url }}" class="custom-block-image img-fluid" alt="{{ $evenement->titre }}">
                            <i class="custom-block-icon bi-link"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 col-12 order-3 order-lg-0">
                    <div class="custom-block-info mt-2 mt-lg-0">
                        <a href="{{ route('site.evenements.show', $evenement->id_evenement) }}" class="events-title mb-3">
                            {{ $evenement->titre }}
                        </a>

                        <p class="mb-0">{{ Str::limit($evenement->description, 120, '…') }}</p>

                        <div class="d-flex flex-wrap border-top mt-4 pt-3">
                            <div class="mb-4 mb-lg-0">
                                <div class="d-flex flex-wrap align-items-center mb-1">
                                    <span class="custom-block-span">Lieu :</span>
                                    <p class="mb-0">{{ $evenement->lieu }}</p>
                                </div>

                                @if($evenement->categorie)
                                <div class="d-flex flex-wrap align-items-center">
                                    <span class="custom-block-span">Catégorie :</span>
                                    <p class="mb-0">{{ $evenement->categorie->nom }}</p>
                                </div>
                                @endif
                            </div>

                            <div class="d-flex flex-wrap ms-lg-auto ms-0 align-items-center">
                                <a href="{{ route('site.evenements.show', $evenement->id_evenement) }}" class="btn custom-btn btn-sm">Plus d'infos</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-lg-12 col-12">
                <div class="alert alert-info alert-dismissible fade show d-flex justify-content-between align-items-center" role="alert">
                    <div>
                        <h5 class="alert-heading mb-2">Aucun résultat trouvé</h5>
                        <p class="mb-0">Aucun événement ne correspond à votre recherche. Essayez avec d'autres mots-clés.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                <div class="mt-4">
                    <h5>Suggestions :</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('site.evenements') }}" class="text-decoration-none">Voir tous les événements</a></li>
                        <li><a href="{{ route('home') }}" class="text-decoration-none">Retour à l'accueil</a></li>
                    </ul>
                </div>
            </div>
            @endforelse

            <div class="col-lg-12 col-12 mt-5">
                {{ $evenements->links() }}
            </div>

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search Hero Background Rotation
        const heroSlides = document.querySelectorAll('.search-hero-section .hero-background-slide');
        let heroBackgroundIndex = 0;

        function showHeroBackground(index) {
            heroSlides.forEach(slide => slide.classList.remove('active'));
            heroSlides[index].classList.add('active');
            heroBackgroundIndex = index;
        }

        if (heroSlides.length > 1) {
            setInterval(() => {
                const nextIndex = (heroBackgroundIndex + 1) % heroSlides.length;
                showHeroBackground(nextIndex);
            }, 4000);
        }
    });
</script>
@endsection
