@extends('site.layouts.app')

@section('title', 'À propos - Itelo Events')

@section('hero')

<section class="hero-section about-hero-section hero-50 d-flex justify-content-center align-items-center" id="section_1">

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
                    <span>La plateforme</span>
                    <span class="cd-words-wrapper">
                        <b class="is-visible">d'événements</b>
                        <b>pensée pour</b>
                        <b>l'Afrique</b>
                    </span>
                </h1>
                <p class="text-white lead">Itelo Events révolutionne la gestion d'événements en Afrique en offrant une solution complète, intuitive et adaptée aux besoins du continent.</p>
                <div class="hero-buttons mt-4">
                    <a href="{{ route('site.evenements') }}" class="btn-hero">Voir les événements</a>
                    <a href="#contact" class="btn-outline-gold">Nous contacter</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')

    <!-- Mission Section -->
    <section class="mission">
        <div class="container">
            <div class="mission-grid">
                <article class="mission-banner-card">
                    <span class="mission-pill">Notre Mission</span>
                    <div class="mission-banner-copy">
                        <h2>Nous aidons les organisateurs africains à créer des événements plus forts.</h2>
                        <p>Itelo Events accompagne chaque étape de l'organisation, de la billetterie à la gestion des participants, dans une plateforme pensée pour les réalités du continent.</p>
                    </div>
                    <div class="mission-banner-meta">
                        <div class="mission-stat">
                            <span>300+</span>
                            <p>organisateurs accompagnés</p>
                        </div>
                        <div class="mission-stat">
                            <span>75%</span>
                            <p>d'inscriptions optimisées</p>
                        </div>
                    </div>
                </article>

                <div class="mission-cards">
                    <div class="mission-card">
                        <div class="card-icon">🎯</div>
                        <div>
                            <h3>Accessibilité</h3>
                            <p>Rendre l'organisation d'événements simple et disponible pour tous les profils d'organisateurs.</p>
                        </div>
                    </div>
                    <div class="mission-card">
                        <div class="card-icon">🌍</div>
                        <div>
                            <h3>Adaptation locale</h3>
                            <p>Prendre en compte les besoins culturels et opérationnels spécifiques à chaque pays.</p>
                        </div>
                    </div>
                    <div class="mission-card">
                        <div class="card-icon">⚡</div>
                        <div>
                            <h3>Innovation</h3>
                            <p>Offrir une expérience fluide, rapide et fiable pour chaque événement.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values">
        <div class="container">
            <div class="section-header">
                <h2>Nos Valeurs</h2>
                <p>Les principes qui guident notre action au quotidien</p>
            </div>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">🤝</div>
                    <h3>Collaboration</h3>
                    <p>Nous construisons des expériences d'événement plus fortes ensemble.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">💡</div>
                    <h3>Innovation</h3>
                    <p>Nous offrons une plateforme moderne et adaptable aux besoins locaux.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🎯</div>
                    <h3>Excellence</h3>
                    <p>Nous livrons une expérience fluide, fiable et professionnelle.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">🌍</div>
                    <h3>Impact</h3>
                    <p>Nous aidons les organisateurs à réussir en Afrique et au-delà.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Platform Features Section -->
    <section class="platform-features">
        <div class="container">
            <div class="section-header">
                <h2>Notre plateforme</h2>
                <p>Un outil complet pour organiser, gérer et faire réussir chaque événement.</p>
            </div>
            <div class="platform-grid">
                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <h3>Création simple</h3>
                    <p>Organisez un événement et publiez-le en quelques minutes.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3>Suivi des inscriptions</h3>
                    <p>Gérez les participants avec des outils clairs et rapides.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📈</div>
                    <h3>Performance</h3>
                    <p>Visualisez les résultats pour ajuster vos choix en temps réel.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team">
        <div class="container">
            <div class="section-header">
                <h2>Notre Équipe</h2>
                <p>Une équipe passionnée d'experts tech et événementiel</p>
            </div>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-avatar">
                        <div class="avatar-placeholder">👨‍💻</div>
                    </div>
                    <h4>Jean Dupont</h4>
                    <p class="member-role">CEO & Co-fondateur</p>
                    <p class="member-bio">Visionnaire produit avec une forte expérience numérique.</p>
                </div>
                <div class="team-member">
                    <div class="member-avatar">
                        <div class="avatar-placeholder">👩‍💼</div>
                    </div>
                    <h4>Marie Koné</h4>
                    <p class="member-role">CTO & Co-fondatrice</p>
                    <p class="member-bio">Pilote la technologie pour des expériences plus simples et puissantes.</p>
                </div>
                <div class="team-member">
                    <div class="member-avatar">
                        <div class="avatar-placeholder">👨‍🎨</div>
                    </div>
                    <h4>Ahmed Toure</h4>
                    <p class="member-role">Designer UX/UI</p>
                    <p class="member-bio">Conçoit des interfaces claires pour les organisateurs et participants.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <div class="cta-content">
                <h2>Prêt à organiser votre prochain événement ?</h2>
                <p>Rejoignez des milliers d'organisateurs qui font confiance à Itelo Events.</p>
                <div class="cta-buttons">
                    <a href="{{ route('site.evenements') }}" class="btn-hero">Explorer les événements</a>
                    <a href="#contact" class="btn-outline-gold">Nous contacter</a>
                </div>
            </div>
        </div>
    </section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // About Hero Background Rotation
        const heroSlides = document.querySelectorAll('.about-hero-section .hero-background-slide');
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
