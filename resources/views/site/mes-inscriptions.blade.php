@extends('site.layouts.app')

@section('title', 'Mes inscriptions - Itelo Events')

@section('hero')

<section class="hero-section inscriptions-hero-section hero-50 d-flex justify-content-center align-items-center" id="section_1">

    <div class="hero-background" id="heroBackground">
        @foreach($heroBackgroundImages as $index => $background)
            <div class="hero-background-slide{{ $index === 0 ? ' active' : '' }}" style="background-image:url('{{ $background }}')"></div>
        @endforeach
    </div>

    <div class="section-overlay"></div>

    <div class="container">
        <div class="row">
            <div class="col-lg-7 col-12">
                <h1 class="cd-headline rotate-1 text-white mb-4 pb-2">
                    <span>Mes</span>
                    <span class="cd-words-wrapper">
                        <b class="is-visible">Inscriptions</b>
                        <b>Événements</b>
                        <b>Réservations</b>
                    </span>
                </h1>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
    <section class="py-5 bg-light mt-5">
        <div class="container">
            <div class="row align-items-end mb-5">
                <div class="col-lg-8">
                    <span class="badge bg-primary bg-opacity-15 text-primary mb-3">Section Mes Inscriptions</span>
                    <h2 class="fw-bold">Suivez vos participations et accédez à vos billets numériques</h2>
                    <p class="text-muted mb-0">Consultez l’ensemble des événements auxquels vous êtes inscrit, visualisez les informations de chaque inscription et téléchargez votre billet avec QR code.</p>
                </div>
                <div class="col-lg-4">
                    <div class="p-4 rounded-4 border border-2 border-primary bg-white shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h3 class="mb-0">{{ $inscriptions->count() }}</h3>
                                <span class="text-secondary small">Inscription(s) enregistrée(s)</span>
                            </div>
                            <div class="text-primary display-6">
                                <i class="bi bi-journal-bookmark"></i>
                            </div>
                        </div>
                        <div class="d-flex gap-3 text-center">
                            <div class="flex-fill">
                                <strong class="d-block">{{ $inscriptions->where('statut', 'Confirmée')->count() }}</strong>
                                <small class="text-success">Confirmées</small>
                            </div>
                            <div class="flex-fill">
                                <strong class="d-block">{{ $inscriptions->where('statut', 'En attente')->count() }}</strong>
                                <small class="text-warning">En attente</small>
                            </div>
                            <div class="flex-fill">
                                <strong class="d-block">{{ $inscriptions->where('statut', 'Annulée')->count() }}</strong>
                                <small class="text-danger">Annulées</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($inscriptions->isEmpty())
                <div class="text-center py-5 rounded-4 bg-white shadow-sm border">
                    <div class="mb-4">
                        <i class="bi bi-calendar-x text-primary" style="font-size: 3rem;"></i>
                    </div>
                    <h3 class="fw-semibold">Aucune inscription pour le moment</h3>
                    <p class="text-muted mb-4">Vous n'êtes inscrit à aucun événement. Découvrez les événements disponibles et réservez votre place dès maintenant.</p>
                    <a href="{{ route('site.evenements') }}" class="btn btn-primary btn-lg">Découvrir les événements</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach($inscriptions as $inscription)
                        @php $ev = $inscription->evenement; @endphp
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                                <div class="row g-0 h-100">
                                    <div class="col-12 col-xl-4 position-relative">
                                        <div class="ratio ratio-4x3">
                                            <img src="{{ $ev->image_url }}" alt="{{ $ev->titre }}" class="img-fluid object-fit-cover">
                                        </div>
                                        <div class="position-absolute top-0 start-0 m-3">
                                            <span class="badge rounded-pill bg-white text-dark px-3 py-2 shadow-sm">{{ $ev->price_label }}</span>
                                        </div>
                                    </div>
                                    <div class="col-12 col-xl-8">
                                        <div class="card-body d-flex flex-column h-100">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div>
                                                    <h5 class="fw-bold mb-1">{{ $ev->titre }}</h5>
                                                    <p class="text-muted mb-2">{{ \Illuminate\Support\Str::limit($ev->description, 100) }}</p>
                                                </div>
                                                <span class="badge rounded-pill 
                                                    @if($inscription->statut === 'Confirmée') bg-success
                                                    @elseif($inscription->statut === 'Annulée') bg-danger
                                                    @else bg-warning text-dark
                                                    @endif px-3 py-2">
                                                    {{ $inscription->statut }}
                                                </span>
                                            </div>

                                            <div class="mb-3">
                                                @if($ev->categories->isNotEmpty())
                                                    @foreach($ev->categories as $categorie)
                                                        <span class="badge bg-primary bg-opacity-15 text-primary me-1 mb-1">{{ $categorie->libelle }}</span>
                                                    @endforeach
                                                @endif
                                            </div>

                                            <ul class="list-unstyled mb-3 text-muted small">
                                                <li class="mb-2"><i class="bi bi-calendar-event me-2"></i> <strong>Date :</strong> {{ $ev->date_debut->format('d M Y') }} à {{ $ev->date_debut->format('H:i') }}</li>
                                                <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> <strong>Lieu :</strong> {{ $ev->lieu }}</li>
                                                <li class="mb-2"><i class="bi bi-person-badge me-2"></i> <strong>Inscrit le :</strong> {{ $inscription->date_inscription->format('d M Y') }}</li>
                                                <li><i class="bi bi-qr-code me-2"></i> <strong>QR code :</strong> disponible dans votre billet</li>
                                            </ul>

                                            <div class="mt-auto">
                                                <div class="d-flex flex-wrap gap-2">
                                                    <a href="{{ route('site.evenements.show', $ev->id_evenement) }}" class="btn btn-outline-primary btn-sm">Voir l'événement</a>
                                                    <a href="{{ route('inscriptions.qr', $ev->id_evenement) }}" class="btn btn-primary btn-sm">
                                                        <i class="bi bi-ticket me-1"></i> Billet & QR
                                                    </a>
                                                    <a href="{{ route('inscriptions.network', $ev->id_evenement) }}" class="btn btn-outline-info btn-sm">
                                                        <i class="bi bi-people me-1"></i> Réseau
                                                    </a>
                                                    @if($inscription->statut !== 'Annulée')
                                                        <form action="{{ route('inscriptions.destroy', $ev->id_evenement) }}" method="POST" class="m-0">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Se désinscrire de cet événement ?')">
                                                                <i class="bi bi-x-circle me-1"></i> Me désinscrire
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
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
        const heroSlides = document.querySelectorAll('.inscriptions-hero-section .hero-background-slide');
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
