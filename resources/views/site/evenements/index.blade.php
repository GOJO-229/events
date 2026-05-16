@extends('site.layouts.app')

@section('title', 'Événements - Itelo Events')

@section('hero')

<section class="hero-section events-hero-section hero-50 d-flex justify-content-center align-items-center" id="section_1">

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
                    <span>Une plateforme,</span>
                    <span class="cd-words-wrapper">
                        <b class="is-visible">Tout-en-un</b>
                        <b>Des solutions</b>
                        <b>Pour tous</b>
                    </span>
                </h1>
                <a href="#section_2" class="btn custom-btn smoothscroll me-3">Explorer</a>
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
                <h2>Événements disponibles
                    <small class="fs-6 text-muted ms-2">({{ $evenements->total() }} événement{{ $evenements->total() > 1 ? 's' : '' }})</small>
                </h2>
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

                        <p class="mb-0">{{ Str::limit($evenement->description, 150, '…') }}</p>

                        <div class="d-flex flex-wrap border-top mt-4 pt-3">
                            <div class="mb-4 mb-lg-0">
                                <div class="d-flex flex-wrap align-items-center mb-1">
                                    <span class="custom-block-span">Lieu :</span>
                                    <p class="mb-0">{{ $evenement->lieu }}</p>
                                </div>

                                <div class="d-flex flex-wrap align-items-center mb-1">
                                    <span class="custom-block-span">Fin :</span>
                                    <p class="mb-0">{{ $evenement->date_fin->format('d M Y') }}</p>
                                </div>

                                @if($evenement->capacite)
                                <div class="d-flex flex-wrap align-items-center">
                                    <span class="custom-block-span">Capacité :</span>
                                    <p class="mb-0">{{ $evenement->capacite }} places</p>
                                </div>
                                @endif
                            </div>

                            <div class="d-flex align-items-center ms-lg-auto">
                                <a href="{{ route('site.evenements.show', $evenement->id_evenement) }}" class="btn custom-btn">Voir détails</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info">Aucun événement disponible pour le moment.</div>
            </div>
            @endforelse

            {{-- Pagination --}}
            @if($evenements->hasPages())
            <div class="col-12 mt-4 d-flex justify-content-center">
                {{ $evenements->links() }}
            </div>
            @endif

        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const heroSlides = document.querySelectorAll('.events-hero-section .hero-background-slide');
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
