@extends('site.layouts.app')

@section('title', 'Accueil - Itelo Events')

@section('hero')
<section class="hero-section home-hero-section d-flex justify-content-center align-items-center" id="section_1">

    <div class="hero-background" id="heroBackground">
        @foreach($heroBackgroundImages as $index => $background)
            <div class="hero-background-slide{{ $index === 0 ? ' active' : '' }}" style="background-image:url('{{ $background }}')"></div>
        @endforeach
    </div>

    <div class="section-overlay"></div>

    <div class="container">
        <div class="row">

            <div class="col-lg-7 col-12 mb-5 mb-lg-0">
                <h2 class="text-white">Bienvenue sur notre plateforme</h2>

                <h1 class="cd-headline rotate-1 text-white mb-4 pb-2">
                    <span>Les événements sont</span>
                    <span class="cd-words-wrapper">
                        <b class="is-visible">Inspirants</b>
                        <b>Accessibles</b>
                        <b>Pour vous</b>
                    </span>
                </h1>

                <div class="custom-btn-group">
                    <a href="{{ route('site.evenements') }}" class="btn custom-btn smoothscroll me-3">Voir les événements</a>

                    @guest
                        <a href="{{ route('register') }}" class="link">S'inscrire gratuitement</a>
                    @endguest
                </div>
            </div>

            <div class="col-lg-5 col-12 d-flex align-items-center justify-content-center">
                <!-- Carrousel des meilleurs événements -->
                <div class="hero-events-carousel">
                    <div class="carousel-container" id="eventsCarousel">
                        @foreach($evenements as $event)
                        <div class="carousel-slide" data-event-id="{{ $event->id_evenement }}">
                            <div class="event-card">
                                <div class="event-card-header">
                                    <div class="event-icon">
                                        <i class="bi bi-megaphone"></i>
                                    </div>
                                </div>
                                <div class="event-card-body">
                                    <span class="event-category">{{ $event->categorie ? $event->categorie->nom : 'Événement' }}</span>
                                    <h4 class="event-title">{{ $event->titre }}</h4>
                                    <div class="event-meta">
                                        <span class="event-date">
                                            <i class="bi bi-calendar-event"></i>
                                            {{ $event->date_debut->format('d M') }} · {{ $event->lieu }}
                                        </span>
                                    </div>
                                </div>
                                <div class="event-card-footer">
                                    <div class="event-participants">
                                        <div class="avatars">
                                            <span class="avatar">K</span>
                                            <span class="avatar">M</span>
                                        </div>
                                        <span class="participants-count">+{{ rand(50, 300) }} participants</span>
                                    </div>
                                    <a href="{{ route('site.evenements.show', $event->id_evenement) }}" class="event-btn">Plus d'infos</a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="carousel-dots" id="carouselDots"></div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection

@section('content')
<section class="events-section section-bg section-padding" id="section_4">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-12 d-flex justify-content-between align-items-center mb-lg-3 mb-2">
                <h2>Événements à venir</h2>
                <a href="{{ route('site.evenements') }}" class="btn custom-btn btn-sm">Voir tous</a>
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
                                <p class="mb-0">{{ $evenement->categorie->libelle }}</p>
                            </div>
                            @endif
                        </div>

                        <div class="d-flex align-items-center ms-lg-auto">
                            <a href="{{ route('site.evenements.show', $evenement->id_evenement) }}" class="btn custom-btn">S'inscrire</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <p class="text-white">Aucun événement disponible pour le moment.</p>
        </div>
        @endforelse

    </div>
</section>

<script>
    // Carrousel auto-scroll
    document.addEventListener('DOMContentLoaded', function() {
        const carousel = document.getElementById('eventsCarousel');
        const dotsContainer = document.getElementById('carouselDots');
        const slides = document.querySelectorAll('.carousel-slide');
        
        if (!carousel || slides.length === 0) return;
        
        let currentIndex = 0;
        
        // Créer les points de navigation
        slides.forEach((_, index) => {
            const dot = document.createElement('div');
            dot.className = 'dot' + (index === 0 ? ' active' : '');
            dot.onclick = () => showSlide(index);
            dotsContainer.appendChild(dot);
        });
        
        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            document.querySelectorAll('.dot').forEach(dot => dot.classList.remove('active'));
            
            slides[index].classList.add('active');
            document.querySelectorAll('.dot')[index].classList.add('active');
            currentIndex = index;
        }
        
        function nextSlide() {
            currentIndex = (currentIndex + 1) % slides.length;
            showSlide(currentIndex);
        }
        
        // Afficher le premier slide
        showSlide(0);
        
        // Auto-scroll toutes les 5 secondes
        setInterval(nextSlide, 5000);
        
        // Navigation au clic sur les dots
        document.querySelectorAll('.dot').forEach((dot, index) => {
            dot.addEventListener('click', () => showSlide(index));
        });

        const heroSlides = document.querySelectorAll('.home-hero-section .hero-background-slide');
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
