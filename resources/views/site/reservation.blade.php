@extends('site.layouts.app')

@section('title', 'Réservation - Itelo Events')

@section('hero')

<section class="hero-section reservation-hero-section hero-50 d-flex justify-content-center align-items-center" id="section_1">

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
                    <span>Réservez votre</span>
                    <span class="cd-words-wrapper">
                        <b class="is-visible">Événement</b>
                        <b>Place</b>
                        <b>Billet</b>
                    </span>
                </h1>
            </div>
        </div>
    </div>
</section>
@endsection

@section('content')
    <section class="book_section layout_padding">
        <div class="container">
            <div class="heading_container">
                <h2>
                    Book A Table
                </h2>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form_container">
                        <form action="">
                            <div>
                                <input type="text" class="form-control" placeholder="Your Name" />
                            </div>
                            <div>
                                <input type="text" class="form-control" placeholder="Phone Number" />
                            </div>
                            <div>
                                <input type="email" class="form-control" placeholder="Your Email" />
                            </div>
                            <div>
                                <select class="form-control nice-select wide">
                                    <option value="" disabled selected>
                                        How many persons?
                                    </option>
                                    <option value="">
                                        2
                                    </option>
                                    <option value="">
                                        3
                                    </option>
                                    <option value="">
                                        4
                                    </option>
                                    <option value="">
                                        5
                                    </option>
                                </select>
                            </div>
                            <div>
                                <input type="date" class="form-control">
                            </div>
                            <div class="btn_box">
                                <button>
                                    Book Now
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="map_container ">
                        <div id="googleMap"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end book section -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Reservation Hero Background Rotation
        const heroSlides = document.querySelectorAll('.reservation-hero-section .hero-background-slide');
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
