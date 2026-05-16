@extends('site.layouts.app')

@section('title', $evenement->titre . ' - Itelo Events')

@section('hero')

<section class="hero-section event-detail-hero-section hero-50 d-flex justify-content-center align-items-center" id="section_1">

    <div class="hero-background" id="heroBackground">
        @foreach($heroBackgroundImages as $index => $background)
            <div class="hero-background-slide{{ $index === 0 ? ' active' : '' }}" style="background-image:url('{{ $background }}')"></div>
        @endforeach
    </div>

    <div class="section-overlay"></div>

    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-12">
                <h1 class="cd-headline rotate-1 text-white mb-4 pb-2">{{ $evenement->titre }}</h1>
                @if($evenement->categorie)
                    <span class="badge bg-light text-dark mb-3">{{ $evenement->categorie->libelle }}</span>
                @endif
                <br>
                <a href="#section_2" class="btn custom-btn smoothscroll me-3">Voir les détails</a>
                <a href="{{ route('site.evenements') }}" class="link smoothscroll">← Retour aux événements</a>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
<section class="events-section events-detail-section section-padding" id="section_2">
    <div class="container">

        {{-- Alertes session --}}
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

        <div class="row">

            {{-- Détail principal --}}
            <div class="col-lg-8 col-md-10 col-12 mx-auto">

                <div class="custom-block-image-wrap mb-4">
                    <img src="{{ $evenement->image_url }}" class="custom-block-image img-fluid" alt="{{ $evenement->titre }}">
                </div>

                <div class="custom-block-info">

                    <p>{!! nl2br(e($evenement->description)) !!}</p>

                    <div class="events-detail-info row my-5">
                        <div class="col-lg-12 col-12">
                            <h4 class="mb-3">Détails de l'événement</h4>
                        </div>

                        <div class="col-lg-3 col-md-6 col-12 mb-3">
                            <span class="custom-block-span">Date de début :</span>
                            <p class="mb-0">{{ $evenement->date_debut->format('d M Y') }}</p>
                            <p class="mb-0 text-muted">{{ $evenement->date_debut->format('H:i') }}</p>
                        </div>

                        <div class="col-lg-3 col-md-6 col-12 mb-3">
                            <span class="custom-block-span">Date de fin :</span>
                            <p class="mb-0">{{ $evenement->date_fin->format('d M Y') }}</p>
                            <p class="mb-0 text-muted">{{ $evenement->date_fin->format('H:i') }}</p>
                        </div>

                        <div class="col-lg-3 col-md-6 col-12 mb-3">
                            <span class="custom-block-span">Lieu :</span>
                            <p class="mb-0">{{ $evenement->lieu }}</p>
                        </div>

                        <div class="col-lg-3 col-md-6 col-12 mb-3">
                            <span class="custom-block-span">Capacité :</span>
                            <p class="mb-0">
                                @if($placesRestantes !== null)
                                    @if($placesRestantes > 0)
                                        {{ $placesRestantes }} / {{ $evenement->capacite }} places
                                    @else
                                        <span class="text-danger fw-bold">Complet</span>
                                    @endif
                                @else
                                    Illimitée
                                @endif
                            </p>
                        </div>
                    </div>

                    {{-- Bouton d'inscription --}}
                    <div class="d-flex gap-3 mt-4">
                        @auth
                            @if($dejaInscrit)
                                <form action="{{ route('inscriptions.destroy', $evenement->id_evenement) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="bi bi-x-circle me-1"></i>Se désinscrire
                                    </button>
                                </form>
                            @elseif($placesRestantes === null || $placesRestantes > 0)
                                <form action="{{ route('inscriptions.store', $evenement->id_evenement) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn custom-btn">
                                        <i class="bi bi-check-circle me-1"></i>S'inscrire à cet événement
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-secondary" disabled>Complet</button>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn custom-btn">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Connectez-vous pour s'inscrire
                            </a>
                        @endauth

                        <a href="{{ route('site.evenements') }}" class="btn custom-btn custom-border-btn">
                            <i class="bi bi-arrow-left me-1"></i>Retour
                        </a>
                    </div>

                </div>
            </div>

        </div>

        {{-- Événements récents --}}
        @if($recents->isNotEmpty())
        <div class="row mt-5">
            <div class="col-12">
                <h3 class="mb-4">Autres événements</h3>
            </div>

            @foreach($recents as $i => $event)
            <div class="row custom-block {{ $i % 2 === 1 ? 'custom-block-bg' : '' }} mb-3">
                <div class="col-lg-2 col-md-4 col-12 order-2 order-md-0 order-lg-0">
                    <div class="custom-block-date-wrap d-flex d-lg-block d-md-block align-items-center mt-3 mt-lg-0 mt-md-0">
                        <h6 class="custom-block-date mb-lg-1 mb-0 me-3 me-lg-0 me-md-0">
                            {{ $event->date_debut->format('d') }}
                        </h6>
                        <strong class="text-white">{{ $event->date_debut->translatedFormat('M Y') }}</strong>
                    </div>
                </div>

                <div class="col-lg-4 col-md-8 col-12 order-1 order-lg-0">
                    <div class="custom-block-image-wrap">
                        <a href="{{ route('site.evenements.show', $event->id_evenement) }}">
                            <img src="{{ $event->image_url }}" class="custom-block-image img-fluid" alt="{{ $event->titre }}">
                            <i class="custom-block-icon bi-link"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-6 col-12 order-3 order-lg-0">
                    <div class="custom-block-info mt-2 mt-lg-0">
                        <a href="{{ route('site.evenements.show', $event->id_evenement) }}" class="events-title mb-3">
                            {{ $event->titre }}
                        </a>
                        <p class="mb-0">{{ Str::limit($event->description, 100, '…') }}</p>
                        <div class="d-flex flex-wrap border-top mt-4 pt-3">
                            <div class="mb-4 mb-lg-0">
                                <div class="d-flex flex-wrap align-items-center mb-1">
                                    <span class="custom-block-span">Lieu :</span>
                                    <p class="mb-0">{{ $event->lieu }}</p>
                                </div>
                            </div>
                            <div class="d-flex align-items-center ms-lg-auto">
                                <a href="{{ route('site.evenements.show', $event->id_evenement) }}" class="btn custom-btn">Voir</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Event Detail Hero Background Rotation
        const heroSlides = document.querySelectorAll('.event-detail-hero-section .hero-background-slide');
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
