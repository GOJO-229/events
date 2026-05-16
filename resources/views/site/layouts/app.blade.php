<!doctype html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="description" content="">

        <title>@yield('title', 'Événements') — Itelo Events</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">

        <link href="{{ asset('TiyaGolfClub-1.0.0/css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('TiyaGolfClub-1.0.0/css/bootstrap-icons.css') }}" rel="stylesheet">
        <link href="{{ asset('TiyaGolfClub-1.0.0/css/templatemo-tiya-golf-club.css') }}" rel="stylesheet">
        <link rel="icon" type="image/svg+xml" href="{{ asset('images/itelo-logo.svg') }}" />

        <style>
            * { box-sizing: border-box; margin: 0; padding: 0; }
            html, body { background: #000000c6 !important; }
            body { font-family: 'Segoe UI', Arial, sans-serif; background: #ffffff !important; color: #1a1a2e; width: 100%; overflow-x: hidden; padding-top: 30px; }
            main { padding-top: 42px; }
            .header { position: fixed; top: 0; left: 0; width: 100%; z-index: 1000; background: transparent; box-shadow: none; transition: all 0.3s ease; backdrop-filter: blur(16px); }
            .header.scrolled { background: rgba(45, 48, 80, 0.96); box-shadow: 0 18px 45px rgba(0, 0, 0, 0.18); }
            .header__inner { display: flex; align-items: center; justify-content: space-between; gap: 18px; max-width: 1200px; margin: 0 auto; padding: 14px 32px; }
            .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; color: inherit; }
            .brand__logo { width: 44px; height: 44px; background: #2D3050; border-radius: 14px; display: flex; align-items: center; justify-content: center; }
            .brand__icon { font-weight: 700; font-size: 18px; color: #D4A857; }
            .brand__copy { line-height: 1; display: flex; flex-direction: column; }
            .brand__title { color: #fff; font-size: 16px; font-weight: 700; }
            .brand__subtitle { color: #D4A857; font-size: 10px; letter-spacing: 1.5px; text-transform: uppercase; margin-top: 4px; }
            .header__nav-wrap { display: flex; align-items: center; flex: 1; justify-content: center; }
            .nav-links { display: flex; align-items: center; gap: 30px; list-style: none; margin: 0; padding: 0; }
            .nav-links li { position: relative; }
            .nav-links a,
            .nav-item__button { color: #fff; text-decoration: none; font-size: 14px; font-weight: 500; background: none; border: none; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; }
            .nav-item__button { padding: 0; }
            .nav-item__button:focus-visible,
            .nav-links a:focus-visible,
            .header__hamburger:focus-visible,
            .header__actions a:focus-visible { outline: 2px solid #D4A857; outline-offset: 4px; }
            .header__actions { display: flex; align-items: center; gap: 12px; }
            .btn-outline-gold { font-size: 13px; color: #D4A857; background: transparent; border: 1.5px solid #D4A857; border-radius: 30px; padding: 8px 22px; cursor: pointer; font-weight: 500; transition: background 0.2s ease, color 0.2s ease; }
            .btn-outline-gold:hover { background: rgba(212, 168, 87, 0.12); }
            .btn-filled-gold { font-size: 13px; color: #fff; background: #D4A857; border: none; border-radius: 30px; padding: 8px 22px; cursor: pointer; font-weight: 500; transition: transform 0.2s ease, box-shadow 0.2s ease; }
            .btn-filled-gold:hover { transform: translateY(-1px); box-shadow: 0 10px 20px rgba(212, 168, 87, 0.26); }
            .header__hamburger { display: none; width: 44px; height: 44px; border-radius: 14px; background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.16); color: #fff; align-items: center; justify-content: center; cursor: pointer; transition: all 0.3s ease; position: relative; }
            .hamburger__bar { width: 20px; height: 2px; background: #fff; border-radius: 999px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); position: absolute; }
            .hamburger__bar:nth-child(1) { top: 14px; }
            .hamburger__bar:nth-child(2) { top: 21px; }
            .hamburger__bar:nth-child(3) { top: 28px; }
            .header__hamburger.open .hamburger__bar:nth-child(1) { transform: translateY(7px) rotate(45deg); }
            .header__hamburger.open .hamburger__bar:nth-child(2) { opacity: 0; transform: scaleX(0); }
            .header__hamburger.open .hamburger__bar:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }
            .header__mobile-backdrop { position: fixed; inset: 0; background: rgba(17, 24, 39, 0.65); opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease; z-index: 990; }
            .header__mobile-menu { position: fixed; top: 64px; left: 0; right: 0; max-height: 0; overflow: hidden; background: #2D3050; opacity: 0; visibility: hidden; transition: max-height 0.3s ease, opacity 0.3s ease; z-index: 995; }
            .header.menu-open .header__mobile-backdrop { opacity: 1; visibility: visible; }
            .header.menu-open .header__mobile-menu { opacity: 1; visibility: visible; max-height: 100vh; }
            .mobile-links { display: flex; flex-direction: column; gap: 4px; padding: 20px 24px 0; margin: 0; list-style: none; }
            .mobile-links a,
            .mobile-links button { display: block; width: 100%; text-align: left; color: #fff; font-size: 16px; font-weight: 500; padding: 18px 0; border-bottom: 1px solid rgba(255,255,255,0.1); background: none; border: none; cursor: pointer; }
            .mobile-actions { display: flex; flex-direction: column; gap: 12px; padding: 20px 24px 28px; }
            .mobile-actions .btn-outline-gold,
            .mobile-actions .btn-filled-gold { width: 100%; justify-content: center; }
            @media (max-width: 992px) {
                .header__inner { padding: 14px 24px; }
            }
            @media (max-width: 768px) {
                .header { background: rgba(45,48,80,0.96); }
                .header__inner { padding: 12px 20px; }
                .header__nav-wrap,
                .header__actions { display: none; }
                .header__hamburger { display: inline-flex; }
                .nav-links { gap: 20px; }
                .header__mobile-menu {
                    position: static;
                    top: auto;
                    left: auto;
                    right: auto;
                    width: 100%;
                    max-height: 0 !important;
                    overflow: hidden !important;
                    opacity: 0 !important;
                    visibility: hidden !important;
                    background: #2D3050 !important;
                    padding-bottom: 0;
                }
                .header__mobile-backdrop { display: none !important; }
                .header.menu-open .header__mobile-menu {
                    position: static;
                    max-height: none !important;
                    overflow: visible !important;
                    opacity: 1 !important;
                    visibility: visible !important;
                    padding-bottom: 18px;
                }
            }

            /* ── HERO ── */
            .hero, .hero-section { background: #2D3050; position: relative; padding: 40px 48px 0; min-height: 420px; display: flex; align-items: center; gap: 40px; overflow: hidden; }
            .hero-section { padding-top: 0px; }
            .hero-bg-blob { position: absolute; top: -40px; right: -60px; width: 420px; height: 320px; background: rgba(212,168,87,0.08); border-radius: 60% 40% 50% 60% / 50% 60% 40% 50%; }
            .hero-text { flex: 1; max-width: 520px; position: relative; z-index: 2; }
            .hero-text .pre-title { font-size: 14px; color: #9A9DB5; margin-bottom: 10px; font-weight: 400; }
            .hero-text h1 { font-size: 36px; font-weight: 700; color: #fff; line-height: 1.2; margin-bottom: 6px; }
            .hero-text h1 em { color: #D4A857; font-style: normal; display: block; }
            .hero-text p { font-size: 14px; color: #9A9DB5; line-height: 1.7; margin-bottom: 28px; max-width: 400px; margin-top: 12px; }
            .hero-btns { display: flex; gap: 16px; align-items: center; flex-wrap: wrap; }
            .btn-hero { background: #D4A857; color: #fff; border: none; border-radius: 30px; padding: 12px 28px; font-size: 14px; font-weight: 600; cursor: pointer; }
            .btn-hero-ghost { background: transparent; color: #D4A857; border: none; font-size: 14px; cursor: pointer; }
            .hero-visual { flex: 0 0 340px; position: relative; z-index: 2; display: flex; justify-content: center; }
            .hero-img-frame { width: 320px; height: 210px; border-radius: 16px; overflow: hidden; background: linear-gradient(135deg, #3D4570 0%, #1E2240 100%); display: flex; align-items: center; justify-content: center; position: relative; }
            .hero-img-inner { text-align: center; }
            .hero-img-inner .event-emoji { font-size: 56px; display: block; margin-bottom: 10px; }
            .hero-img-inner .event-label { font-size: 13px; color: rgba(255,255,255,0.6); }
            .live-badge { position: absolute; top: 12px; right: 12px; background: rgba(212,168,87,0.9); color: #fff; font-size: 11px; padding: 4px 12px; border-radius: 20px; font-weight: 600; display: flex; align-items: center; gap: 5px; }
            .live-dot { width: 6px; height: 6px; border-radius: 50%; background: #fff; }
            .participants-pill { position: absolute; bottom: -12px; left: 50%; transform: translateX(-50%); background: #fff; border-radius: 30px; padding: 7px 18px; font-size: 12px; color: #2D3050; display: flex; align-items: center; gap: 8px; white-space: nowrap; box-shadow: 0 4px 16px rgba(0,0,0,0.15); }
            .pp-avs { display: flex; }
            .pp-av { width: 20px; height: 20px; border-radius: 50%; border: 1.5px solid #fff; display: flex; align-items: center; justify-content: center; font-size: 9px; color: #fff; font-weight: 600; }
            .pp-av:nth-child(1) { background: #7BBFB0; margin-right: -6px; }
            .pp-av:nth-child(2) { background: #D4A857; margin-right: -6px; }
            .pp-av:nth-child(3) { background: #9B6BB5; }

            /* ── WAVE dark → beige ── */
            .wave-to-beige { display: block; width: 100%; background: #2D3050; margin-bottom: -2px; }
            .wave-to-dark { display: block; width: 100%; background: #F5F0E8; margin-bottom: -2px; }
            .wave-to-sage { display: block; width: 100%; background: #F5F0E8; margin-bottom: -2px; }

            /* ── SERVICES ── */
            .services { background: #F5F0E8; padding: 56px 48px 40px; }
            .section-title { font-size: 26px; font-weight: 700; color: #1a1a2e; margin-bottom: 8px; }
            .section-sub { font-size: 14px; color: #6B6C7A; line-height: 1.7; margin-bottom: 36px; max-width: 480px; }
            .services-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 18px; }
            .svc-card { background: #fff; border-radius: 16px; padding: 24px 20px; border: 0.5px solid rgba(45,48,80,0.08); }
            .svc-icon-wrap { width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; margin-bottom: 14px; }
            .svc-icon-wrap.gold { background: rgba(212,168,87,0.12); }
            .svc-icon-wrap.teal { background: rgba(123,191,176,0.15); }
            .svc-icon-wrap.navy { background: rgba(45,48,80,0.08); }
            .svc-icon-wrap.sage { background: rgba(123,191,176,0.2); }
            .svc-title { font-size: 15px; font-weight: 600; color: #1a1a2e; margin-bottom: 6px; }
            .svc-desc { font-size: 13px; color: #6B6C7A; line-height: 1.6; }

            .platform-features { background: #ffffff; padding: 56px 48px; }
            .platform-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-top: 24px; }
            .feature-card { background: #F8F9FC; border-radius: 18px; padding: 28px 22px; border: 0.5px solid rgba(45,48,80,0.08); display: grid; gap: 16px; }
            .feature-icon { width: 48px; height: 48px; border-radius: 16px; display: grid; place-items: center; background: rgba(212,168,87,0.14); font-size: 24px; }
            .feature-card h3 { font-size: 16px; font-weight: 700; color: #1a1a2e; }
            .feature-card p { font-size: 14px; color: #6B6C7A; line-height: 1.7; }

            /* ── EVENTS ── */
            .events { background: #2D3050; padding: 56px 48px 40px; }
            .events-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 32px; flex-wrap: wrap; gap: 16px; }
            .events .section-title { color: #fff; }
            .events .section-sub { color: #9A9DB5; margin-bottom: 0; }
            .events-list { display: flex; flex-direction: column; gap: 20px; }
            .ev-row { background: rgba(255,255,255,0.05); border: 0.5px solid rgba(255,255,255,0.08); border-radius: 16px; display: flex; gap: 0; overflow: hidden; }
            .ev-date-block { flex: 0 0 90px; background: #7BBFB0; display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 16px 8px; }
            .ev-date-block.gold { background: #D4A857; }
            .ev-date-block.navy { background: #4A5080; }
            .ev-date-num { font-size: 28px; font-weight: 700; color: #fff; line-height: 1; }
            .ev-date-month { font-size: 12px; color: rgba(255,255,255,0.85); margin-top: 4px; text-transform: uppercase; letter-spacing: 1px; }
            .ev-img-block { flex: 0 0 140px; overflow: hidden; }
            .ev-img-block div { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 40px; }
            .ev-img-block.conf div { background: linear-gradient(135deg, #1A1260 0%, #5B4FD1 100%); }
            .ev-img-block.wed div { background: linear-gradient(135deg, #4B1220 0%, #C44E78 100%); }
            .ev-img-block.biz div { background: linear-gradient(135deg, #0F2E1A 0%, #2E8A52 100%); }
            .ev-content { flex: 1; padding: 18px 20px; }
            .ev-tag { display: inline-block; font-size: 11px; color: #D4A857; background: rgba(212,168,87,0.12); border-radius: 20px; padding: 3px 10px; margin-bottom: 8px; }
            .ev-title { font-size: 16px; font-weight: 600; color: #fff; margin-bottom: 6px; }
            .ev-desc { font-size: 13px; color: #9A9DB5; line-height: 1.6; margin-bottom: 12px; }
            .ev-meta-row { display: flex; gap: 16px; flex-wrap: wrap; }
            .ev-meta-item { font-size: 12px; color: #9A9DB5; display: flex; align-items: center; gap: 4px; }
            .ev-action { flex: 0 0 120px; display: flex; align-items: center; justify-content: center; padding: 16px; }
            .btn-ev { background: #D4A857; color: #fff; border: none; border-radius: 30px; padding: 10px 20px; font-size: 13px; font-weight: 600; cursor: pointer; white-space: nowrap; }

            /* ── WHY US ── */
            .why { background: #F5F0E8; padding: 56px 48px; }
            .why-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-top: 8px; }
            .why-card { background: #fff; border-radius: 16px; padding: 24px 20px; border: 0.5px solid rgba(45,48,80,0.07); display: flex; gap: 14px; align-items: flex-start; }
            .why-icon { width: 38px; height: 38px; border-radius: 10px; background: rgba(123,191,176,0.18); display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
            .why-body h4 { font-size: 14px; font-weight: 600; color: #1a1a2e; margin-bottom: 5px; }
            .why-body p { font-size: 13px; color: #6B6C7A; line-height: 1.6; }

            /* ── CTA ── */
            .cta { background: #2D3050; padding: 56px 48px; text-align: center; }
            .cta h2 { font-size: 28px; font-weight: 700; color: #fff; margin-bottom: 12px; }
            .cta p { font-size: 14px; color: #9A9DB5; max-width: 400px; margin: 0 auto 28px; line-height: 1.7; }
            .cta-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }

            /* ── FOOTER ── */
            .footer { background: #F5F0E8; padding: 40px 48px 0; position: relative; }
            .footer-inner { display: flex; justify-content: space-between; gap: 40px; flex-wrap: wrap; margin-bottom: 40px; }
            .footer-brand .brand-name { font-size: 18px; font-weight: 700; color: #1a1a2e; }
            .footer-brand .brand-sub { font-size: 10px; letter-spacing: 2px; color: #9A9DB5; text-transform: uppercase; }
            .footer-brand p { font-size: 13px; color: #6B6C7A; margin-top: 10px; max-width: 200px; line-height: 1.6; }
            .footer-col h5 { font-size: 13px; font-weight: 600; color: #1a1a2e; margin-bottom: 14px; }
            .footer-col ul { list-style: none; display: flex; flex-direction: column; gap: 8px; }
            .footer-col ul li { font-size: 13px; color: #6B6C7A; cursor: pointer; }
            .footer-col ul li:hover { color: #1a1a2e; }
            .footer-socials { display: flex; gap: 10px; margin-top: 12px; }
            .soc-btn { width: 34px; height: 34px; border-radius: 50%; background: #2D3050; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 14px; cursor: pointer; }
            .footer-wave { display: block; width: 100%; margin-bottom: -4px; }
            .footer-bottom-band { background: #7BBFB0; padding: 14px 48px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; }
            .footer-bottom-band span { font-size: 12px; color: rgba(255,255,255,0.95); }

            @media (max-width: 640px) {
                .brand { gap: 8px; }
                .brand__logo { width: 36px; height: 36px; border-radius: 10px; }
                .brand__icon { font-size: 14px; }
                .brand__title { font-size: 13px; }
                .brand__subtitle { font-size: 8px; letter-spacing: 1px; margin-top: 2px; }
                .footer-bottom-band { flex-direction: column; padding: 14px 20px; }
                .footer-bottom-band span { text-align: center; }
                .nav { padding: 12px 20px; }
                .nav-links { display: none; }
                .header__inner { padding: 12px 18px; }
                .header__actions { display: none; }
                .mission {
                    padding: 32px 16px 32px !important;
                }
                .mission-banner-card {
                    min-height: 360px;
                    padding: 22px 18px;
                }
                .mission-banner-copy h2 {
                    font-size: 1.8rem;
                    margin-bottom: 16px;
                }
                .mission-banner-copy p {
                    font-size: 0.9rem;
                    margin-bottom: 22px;
                }
                .mission-stat {
                    padding: 16px 14px;
                }
                .mission-stat span {
                    font-size: 1.6rem;
                }
                .mission-stat p {
                    font-size: 0.85rem;
                }
                .mission-card {
                    padding: 18px 14px;
                    gap: 14px;
                }
                .card-icon {
                    width: 40px;
                    height: 40px;
                    font-size: 1.2rem;
                }
                .mission-card h3 {
                    font-size: 0.95rem;
                }
                .mission-card p {
                    font-size: 0.85rem;
                }
                .section-title { font-size: 22px; }
                .feature-card, .value-card, .team-member {
                    padding: 20px 16px;
                }
                .about-hero-section {
                    min-height: calc(100vh - 64px);
                    padding: 60px 16px 40px;
                }
                .about-hero-section .cd-headline {
                    font-size: 1.8rem;
                }
                .about-hero-section .lead {
                    font-size: 0.9rem;
                }
                .about-hero-section .hero-buttons {
                    flex-direction: column;
                    gap: 12px;
                }
                .about-hero-section .btn-hero,
                .about-hero-section .btn-outline {
                    width: 100%;
                    padding: 12px 16px;
                    font-size: 13px;
                    min-width: auto;
                }
                .hero-section { padding: 32px 18px 40px; min-height: auto; align-items: flex-start; }
                .hero-background, .section-overlay { top: 0; height: 100%; }
                .hero-section .container { max-width: 100%; padding: 0; }
                .hero-section .row { display: flex; flex-direction: column; align-items: center; gap: 28px; }
                .hero-section .col-lg-7, .hero-section .col-12 { width: 100%; max-width: 680px; }
                .hero-section .col-lg-5 { display: none; }
                .hero-section h2, .hero-section h1, .hero-section p { text-align: center; }
                .hero-section h2 { font-size: 20px; margin-bottom: 16px; }
                .hero-section h1 { font-size: 30px; line-height: 1.1; }
                .custom-btn-group { display: flex; flex-direction: column; align-items: center; gap: 12px; width: 100%; }
                .custom-btn-group .btn.custom-btn, .custom-btn-group .link { width: 100%; max-width: 320px; }
                .custom-btn-group .link { text-align: center; }
                .custom-btn-group .btn.custom-btn { padding: 14px 0; }
                body { padding-top: 64px; }
                .services, .events, .why, .cta { padding: 32px 20px; }
                .footer { padding: 32px 20px 0; }
                .footer-bottom-band { padding: 12px 20px; }
                .ev-row { flex-wrap: wrap; }
                .ev-img-block { flex: 0 0 100%; height: 120px; }
                .ev-action { flex: 0 0 100%; padding: 16px; text-align: center; }
            }
                .services-grid, .platform-grid, .why-grid { grid-template-columns: 1fr; gap: 16px; }
                .events-header { flex-direction: column; align-items: flex-start; gap: 12px; }
                .footer-inner { flex-direction: column; gap: 24px; text-align: center; }
                .footer-socials { justify-content: center; }
            
        </style>

        <link href="{{ asset('assets/site/assets/css/custom.css') }}" rel="stylesheet">

        @stack('styles')

        <style>
            @media (max-width: 768px) {
                .header__inner { justify-content: space-between; padding: 12px 18px; }
                .header__nav-wrap,
                .header__actions { display: none !important; }
                .header__hamburger { display: inline-flex !important; }
                .home-hero-section,
                .events-hero-section,
                .about-hero-section { min-height: calc(100vh - 64px); padding: 90px 18px 40px; }
                .home-hero-section .container { padding: 0; max-width: 100%; position: relative; z-index: 5; }
                .home-hero-section .row { display: flex; flex-direction: column; align-items: center; gap: 28px; }
                .home-hero-section .col-lg-7,
                .home-hero-section .col-12 { width: 100%; max-width: 680px; }
                .home-hero-section .col-lg-5 { display: none !important; }
                .home-hero-section h2 { font-size: 20px; margin-bottom: 16px; }
                .home-hero-section h1 { font-size: 30px; line-height: 1.1; }
                .home-hero-section .custom-btn-group { display: flex; flex-direction: column; align-items: center; width: 100%; gap: 12px; }
                .home-hero-section .custom-btn-group .btn.custom-btn,
                .home-hero-section .custom-btn-group .link { width: 100%; max-width: 320px; }
                .home-hero-section .custom-btn-group .link { text-align: center; color: #fff; opacity: 0.95; }
                .home-hero-section .hero-events-carousel { display: none !important; }
                .hero-background,
                .section-overlay { position: absolute; inset: 0; }
                .hero-background-slide { background-position: center; }
            }
            .about-hero-section {
                position: relative;
                overflow: hidden;
                min-height: 90vh;
                padding: 100px 0 80px;
            }
            .about-hero-section::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 88px;
                z-index: 4;
                background: #2D3050;
                clip-path: polygon(0 0, 100% 0, 100% 72%, 88% 60%, 74% 76%, 60% 62%, 48% 78%, 34% 62%, 20% 78%, 0 66%);
            }
            .home-hero-section {
                position: relative;
                overflow: hidden;
            }
            .home-hero-section::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 88px;
                z-index: 4;
                background: #2D3050;
                clip-path: polygon(0 0, 100% 0, 100% 72%, 88% 60%, 74% 76%, 60% 62%, 48% 78%, 34% 62%, 20% 78%, 0 66%);
            }
            .events-hero-section .container {
                position: relative;
                z-index: 5;
            }
            .events-hero-section::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 88px;
                z-index: 4;
                background: #2D3050;
                clip-path: polygon(0 0, 100% 0, 100% 72%, 88% 60%, 74% 76%, 60% 62%, 48% 78%, 34% 62%, 20% 78%, 0 66%);
            }
            .event-detail-hero-section .container {
                position: relative;
                z-index: 5;
            }
            .event-detail-hero-section::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 88px;
                z-index: 4;
                background: #2D3050;
                clip-path: polygon(0 0, 100% 0, 100% 72%, 88% 60%, 74% 76%, 60% 62%, 48% 78%, 34% 62%, 20% 78%, 0 66%);
            }
            .inscriptions-hero-section .container {
                position: relative;
                z-index: 5;
            }
            .inscriptions-hero-section::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 88px;
                z-index: 4;
                background: #2D3050;
                clip-path: polygon(0 0, 100% 0, 100% 72%, 88% 60%, 74% 76%, 60% 62%, 48% 78%, 34% 62%, 20% 78%, 0 66%);
            }
            .about-hero-section .container {
                position: relative;
                z-index: 5;
                max-width: 1100px;
                margin: 0 auto;
            }
            .about-hero-section .cd-headline {
                font-size: 3.6rem;
                line-height: 1.05;
                max-width: 720px;
            }
            .about-hero-section .lead {
                font-size: 1.15rem;
                max-width: 620px;
                color: rgba(255,255,255,0.88);
                margin-top: 20px;
            }
            .about-hero-section .hero-buttons {
                display: flex;
                flex-wrap: wrap;
                gap: 14px;
                margin-top: 32px;
            }
            .about-hero-section .btn-hero,
            .about-hero-section .btn-outline {
                min-width: 180px;
            }
            .about-hero-section .btn-outline {
                background: rgba(255, 255, 255, 0.12);
                color: #fff;
                border: 1px solid rgba(255,255,255,0.24);
            }
            .about-hero-section .btn-outline:hover {
                background: rgba(255,255,255,0.18);
            }
            .about-hero-section .section-overlay {
                background: rgba(15, 20, 25, 0.55);
            }
            .about-hero-section .hero-background-slide {
                background-position: center center;
                background-size: cover;
                filter: brightness(0.6) saturate(1.05);
            }
            .about-hero-section .cd-headline .cd-words-wrapper b {
                color: #D4A857;
            }
            .mission,
            .values,
            .team,
            .story,
            .cta {
                max-width: 1180px;
                margin: 0 auto;
            }
            .mission {
                padding-top: 60px;
                padding: 120px 0 60px;
                background: #ffffff;
            }
            .mission-grid {
                display: grid;
                grid-template-columns: minmax(0, 1.25fr) minmax(300px, 0.75fr);
                gap: 30px;
                align-items: stretch;
            }
            .mission-banner-card {
                position: relative;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                min-height: 520px;
                padding: 38px 36px;
                border-radius: 32px;
                overflow: hidden;
                background: linear-gradient(180deg, #1C2445 0%, #26385D 100%);
                color: #fff;
                box-shadow: 0 40px 120px rgba(15, 23, 42, 0.16);
            }
            .mission-banner-card::before {
                content: '';
                position: absolute;
                inset: 0;
                background: radial-gradient(circle at 20% 20%, rgba(212, 168, 87, 0.16), transparent 34%),
                            radial-gradient(circle at 80% 80%, rgba(123, 191, 176, 0.14), transparent 28%);
                pointer-events: none;
            }
            .mission-banner-card > * {
                position: relative;
                z-index: 1;
            }
            .mission-pill {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                padding: 10px 16px;
                border-radius: 999px;
                background: rgba(255, 255, 255, 0.12);
                color: rgba(255, 255, 255, 0.92);
                font-size: 0.85rem;
                font-weight: 600;
                margin-bottom: 24px;
                text-transform: uppercase;
                letter-spacing: 0.08em;
            }
            .mission-banner-copy h2 {
                font-size: clamp(2.2rem, 3vw, 3.3rem);
                line-height: 1.05;
                margin-bottom: 24px;
            }
            .mission-banner-copy p {
                font-size: 1rem;
                line-height: 1.8;
                max-width: 560px;
                color: rgba(255, 255, 255, 0.86);
                margin-bottom: 35px;
            }
            .mission-banner-meta {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 18px;
            }
            .mission-stat {
                padding: 24px 22px;
                border-radius: 22px;
                background: rgba(255, 255, 255, 0.08);
                border: 1px solid rgba(255, 255, 255, 0.12);
                color: #fff;
            }
            .mission-stat span {
                display: block;
                font-size: 2.15rem;
                font-weight: 700;
                line-height: 1;
                margin-bottom: 8px;
            }
            .mission-stat p {
                margin: 0;
                color: rgba(255, 255, 255, 0.75);
                font-size: 0.95rem;
                line-height: 1.7;
            }
            .mission-cards {
                display: grid;
                gap: 20px;
            }
            .mission-card {
                display: grid;
                grid-template-columns: auto 1fr;
                gap: 18px;
                align-items: start;
                padding: 24px 24px 24px 20px;
                border-radius: 22px;
                background: #ffffff;
                box-shadow: 0 20px 45px rgba(15, 23, 42, 0.08);
                border: 1px solid rgba(15, 23, 42, 0.06);
            }
            .card-icon {
                width: 52px;
                height: 52px;
                border-radius: 16px;
                display: grid;
                place-items: center;
                font-size: 1.45rem;
                background: #f3f7ff;
            }
            .mission-card h3 {
                font-size: 1.1rem;
                margin: 0 0 8px;
                color: #0f172a;
            }
            .mission-card p {
                margin: 0;
                color: #475569;
                line-height: 1.75;
            }
            .mission-image {
                display: none;
            }
            .mission-placeholder {
                display: none;
            }
            .values {
                padding: 80px 0 60px;
                background: #2D3050;
            }
            .values .section-header h2 {
                color: #ffffff;
            }
            .values .section-header p {
                color: rgba(255,255,255,0.82);
            }
            .values-grid {
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                gap: 24px;
            }
            .value-card {
                background: #ffffff;
                padding: 32px 24px;
                border-radius: 24px;
                box-shadow: 0 24px 60px rgba(15, 23, 42, 0.06);
                text-align: center;
                min-height: 220px;
            }
            .value-icon {
                font-size: 2.2rem;
                margin-bottom: 20px;
                width: 64px;
                height: 64px;
                line-height: 64px;
                background: #2D3050;
                border-radius: 18px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                color: #ffffff;
            }
            .value-card h3 {
                font-size: 1.18rem;
                margin-bottom: 12px;
                color: #0f172a;
            }
            .value-card p {
                color: #475569;
                line-height: 1.7;
                margin: 0;
            }
            .platform-features {
                padding: 80px 0 60px;
                background: #ffffff;
            }
            .platform-grid {
                grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
                gap: 24px;
            }
            .feature-card {
                padding: 32px 26px;
                border-radius: 24px;
                box-shadow: 0 24px 70px rgba(15, 23, 42, 0.06);
                background: #ffffff;
            }
            .feature-icon {
                width: 58px;
                height: 58px;
                border-radius: 18px;
                background: #2D3050;
                color: #fff;
                margin-bottom: 22px;
                display: grid;
                place-items: center;
            }
            .feature-card h3 {
                font-size: 1.15rem;
                margin-bottom: 14px;
                color: #0f172a;
            }
            .feature-card p {
                color: #475569;
                margin: 0;
            }
            .team {
                padding: 80px 0 70px;
                background: #2D3050;
            }
            .team .section-header h2 {
                color: #ffffff;
            }
            .team .section-header p {
                color: rgba(255,255,255,0.82);
            }
            .team-grid {
                grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
                gap: 24px;
            }
            .team-member {
                padding: 34px 24px;
                border-radius: 24px;
                background: #ffffff;
                box-shadow: 0 24px 70px rgba(15, 23, 42, 0.06);
                text-align: center;
            }
            .member-avatar {
                width: 96px;
                height: 96px;
                margin: 0 auto 18px;
                border-radius: 22px;
                background: linear-gradient(135deg, #D4A857 0%, #1a365d 100%);
                display: grid;
                place-items: center;
                box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
            }
            .avatar-placeholder {
                font-size: 2rem;
            }
            .team-member h4 {
                font-size: 1.15rem;
                margin-bottom: 8px;
                color: #0f172a;
            }
            .member-role {
                color: #D4A857;
                margin-bottom: 14px;
                font-weight: 600;
            }
            .member-bio {
                color: #475569;
                line-height: 1.75;
                font-size: 0.97rem;
                margin: 0;
            }
            .cta {
                padding: 80px 0 90px;
                background: #0f172a;
                color: #fff;
            }
            .cta-content {
                text-align: center;
                max-width: 720px;
                margin: 0 auto;
            }
            .cta h2 {
                font-size: 2.5rem;
                margin-bottom: 18px;
                color: #fff;
            }
            .cta p {
                color: rgba(255,255,255,0.78);
                max-width: 620px;
                margin: 0 auto 32px;
                line-height: 1.8;
            }
            .cta-buttons {
                display: flex;
                justify-content: center;
                flex-wrap: wrap;
                gap: 16px;
            }
            .cta-buttons .btn-hero,
            .cta-buttons .btn-outline-gold {
                min-width: 180px;
                padding: 14px 28px;
            }
            .cta-buttons .btn-outline-gold {
                background: transparent;
                border-color: #fff;
                color: #fff;
            }
            .cta-buttons .btn-outline-gold:hover {
                background: rgba(255,255,255,0.12);
            }
            .section-header {
                margin-bottom: 50px;
            }
            .section-header h2 {
                font-size: 2.6rem;
            }
            @media (max-width: 992px) {
                .mission-content,
                .mission-grid,
                .story-content,
                .mission-points,
                .values-grid,
                .platform-grid,
                .team-grid {
                    grid-template-columns: 1fr;
                }
                .mission {
                    padding: 40px 18px 40px !important;
                }
                .mission-banner-card {
                    min-height: 420px;
                    padding: 28px 24px;
                }
                .mission-banner-copy h2 {
                    font-size: 2.2rem;
                }
                .mission-banner-copy p {
                    font-size: 0.95rem;
                    margin-bottom: 28px;
                }
                .mission-banner-meta {
                    grid-template-columns: 1fr;
                }
                .mission-stat {
                    padding: 18px 18px;
                }
                .mission-stat span {
                    font-size: 1.8rem;
                    margin-bottom: 6px;
                }
                .mission-stat p {
                    font-size: 0.9rem;
                }
                .mission-card {
                    padding: 22px 18px;
                }
                .card-icon {
                    width: 46px;
                    height: 46px;
                    font-size: 1.3rem;
                }
                .mission-card h3 {
                    font-size: 1rem;
                }
                .mission-points {
                    gap: 16px;
                }
                .feature-card,
                .value-card,
                .team-member {
                    padding: 24px 18px;
                }
                .about-hero-section {
                    padding: 70px 18px 50px;
                    min-height: auto;
                }
                .about-hero-section .cd-headline {
                    font-size: 2.2rem;
                }
                .about-hero-section .lead {
                    font-size: 0.95rem;
                }
                .about-hero-section .hero-buttons {
                    gap: 10px;
                }
                .about-hero-section .btn-hero,
                .about-hero-section .btn-outline {
                    padding: 12px 20px;
                    font-size: 13px;
                    min-width: 140px;
                }
            }
        </style>
    </head>

    <body>

        <main>

            <!-- NAVBAR -->
            <nav class="header" aria-label="Menu principal">
                <div class="header__inner">
                    <a href="{{ route('home') }}" class="brand">
                        <span class="brand__logo" aria-hidden="true"><span class="brand__icon">I</span></span>
                        <span class="brand__copy">
                            <span class="brand__title">Itelo</span>
                            <span class="brand__subtitle">EVENTS</span>
                        </span>
                    </a>

                    <button class="header__hamburger" type="button" aria-label="Ouvrir le menu principal" aria-expanded="false">
                        <span class="hamburger__bar"></span>
                        <span class="hamburger__bar"></span>
                        <span class="hamburger__bar"></span>
                    </button>

                    <div class="header__nav-wrap">
                        <ul class="nav-links">
                            <li><a href="{{ route('home') }}">Accueil</a></li>
                            <li><a href="{{ route('site.evenements') }}">Événements</a></li>
                            <li><a href="{{ route('site.about') }}">À propos</a></li>
                            <li><a href="#">Tarifs</a></li>
                        </ul>
                    </div>

                    <div class="header__actions">
                        @guest
                            <a href="{{ route('login') }}" class="btn-outline-gold">Connexion</a>
                            <a href="{{ route('register') }}" class="btn-filled-gold">Créer un compte</a>
                        @else
                            @if(Auth::user()->canCreateEvents())
                                <a href="{{ route('dashboard.evenements.create') }}" class="btn-outline-gold me-2">Créer un événement</a>
                            @endif
                            <div class="dropdown">
                                <a class="btn btn-outline-gold dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ Auth::user()->personne?->prenom ?? Auth::user()->email }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Mon profil</a></li>
                                    <li><a class="dropdown-item" href="{{ route('inscriptions.mes') }}">Mes inscriptions</a></li>
                                    <li><a class="dropdown-item" href="{{ route('messages.index') }}">
                                        Messagerie
                                        @if(Auth::user()->unreadMessagesCount() > 0)
                                            <span class="badge bg-danger ms-2">{{ Auth::user()->unreadMessagesCount() }}</span>
                                        @endif
                                    </a></li>
                                    <li><a class="dropdown-item" href="{{ route('notifications.index') }}">
                                        Notifications
                                        @if(Auth::user()->unreadNotificationsCount() > 0)
                                            <span class="badge bg-danger ms-2">{{ Auth::user()->unreadNotificationsCount() }}</span>
                                        @endif
                                    </a></li>
                                    @if(Auth::user()->hasDashboardAccess())
                                    <li><a class="dropdown-item" href="{{ route('dashboard') }}">Dashboard</a></li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li><form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Déconnexion</button>
                                    </form></li>
                                </ul>
                            </div>
                        @endguest
                    </div>
                </div>

                <div class="header__mobile-backdrop"></div>
                <div class="header__mobile-menu" aria-hidden="true">
                    <ul class="mobile-links">
                        <li><a href="{{ route('home') }}">Accueil</a></li>
                        <li><a href="{{ route('site.evenements') }}">Événements</a></li>
                        <li><a href="{{ route('site.about') }}">À propos</a></li>
                        <li><a href="#">Tarifs</a></li>
                    </ul>
                    <div class="mobile-actions">
                        @guest
                            <a href="{{ route('login') }}" class="btn-outline-gold">Connexion</a>
                            <a href="{{ route('register') }}" class="btn-filled-gold">Créer un compte</a>
                        @else
                            @if(Auth::user()->canCreateEvents())
                                <a href="{{ route('dashboard.evenements.create') }}" class="btn-outline-gold">Créer un événement</a>
                            @endif
                            <a href="{{ route('profile.edit') }}" class="btn-outline-gold">Mon profil</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn-filled-gold">Déconnexion</button>
                            </form>
                        @endguest
                    </div>
                </div>
            </nav>

            @yield('hero')

            @yield('content')

        </main>

        <!-- FOOTER -->
        <footer class="footer">
            <div class="footer-inner">
                <div class="footer-brand">
                    <div>
                        <div class="brand-name">Itelo</div>
                        <div class="brand-sub">Events</div>
                    </div>
                    <p>La plateforme de gestion d'événements pensée pour l'Afrique et au-delà.</p>
                    <div class="footer-socials">
                        <div class="soc-btn">in</div>
                        <div class="soc-btn">tw</div>
                        <div class="soc-btn">fb</div>
                    </div>
                </div>
                <div class="footer-col">
                    <h5>Navigation</h5>
                    <ul>
                        <li><a href="{{ route('home') }}">Accueil</a></li>
                        <li><a href="{{ route('site.evenements') }}">Événements</a></li>
                        <li><a href="{{ route('site.about') }}">À propos</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h5>Produit</h5>
                    <ul>
                        <li><a href="#">Fonctionnalités</a></li>
                        <li><a href="#">Tarifs</a></li>
                        <li><a href="#">API</a></li>
                        <li><a href="#">Nouveautés</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h5>Légal</h5>
                    <ul>
                        <li><a href="#">CGU</a></li>
                        <li><a href="#">Confidentialité</a></li>
                        <li><a href="#">Cookies</a></li>
                    </ul>
                </div>
            </div>
            <!-- Wave vers sage -->
            <svg class="footer-wave" viewBox="0 0 1440 80" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
                <path d="M0,30 C300,80 600,10 900,55 C1100,85 1300,20 1440,45 L1440,80 L0,80 Z" fill="#7BBFB0"/>
            </svg>
        </footer>
        <div class="footer-bottom-band">
            <span>© {{ date('Y') }} Itelo Events – Plateforme de Gestion d'Événements</span>
            <span>Made with ♥ in Cotonou</span>
        </div>

        <script src="{{ asset('TiyaGolfClub-1.0.0/js/jquery.min.js') }}"></script>
        <script src="{{ asset('TiyaGolfClub-1.0.0/js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ asset('TiyaGolfClub-1.0.0/js/jquery.sticky.js') }}"></script>
        <script src="{{ asset('TiyaGolfClub-1.0.0/js/click-scroll.js') }}"></script>
        <script src="{{ asset('TiyaGolfClub-1.0.0/js/animated-headline.js') }}"></script>
        <script src="{{ asset('TiyaGolfClub-1.0.0/js/modernizr.js') }}"></script>
        <script src="{{ asset('TiyaGolfClub-1.0.0/js/custom.js') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const header = document.querySelector('.header');
                const hamburger = document.querySelector('.header__hamburger');
                const mobileMenu = document.querySelector('.header__mobile-menu');
                const backdrop = document.querySelector('.header__mobile-backdrop');
                const mobileLinks = document.querySelectorAll('.header__mobile-menu a');

                if (!header || !hamburger || !mobileMenu || !backdrop) return;

                const updateHeaderScroll = () => {
                    header.classList.toggle('scrolled', window.scrollY > 50);
                };

                const closeMobileMenu = () => {
                    header.classList.remove('menu-open');
                    hamburger.classList.remove('open');
                    hamburger.setAttribute('aria-expanded', 'false');
                    mobileMenu.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                };

                const openMobileMenu = () => {
                    header.classList.add('menu-open');
                    hamburger.classList.add('open');
                    hamburger.setAttribute('aria-expanded', 'true');
                    mobileMenu.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = '';
                };

                hamburger.addEventListener('click', function (event) {
                    event.stopPropagation();
                    if (header.classList.contains('menu-open')) {
                        closeMobileMenu();
                    } else {
                        openMobileMenu();
                    }
                });

                backdrop.addEventListener('click', closeMobileMenu);
                mobileLinks.forEach(function (link) {
                    link.addEventListener('click', closeMobileMenu);
                });

                const initMobileMenu = () => {
                    if (window.innerWidth <= 768) {
                        openMobileMenu();
                    } else {
                        closeMobileMenu();
                    }
                };

                window.addEventListener('resize', initMobileMenu);
                window.addEventListener('scroll', updateHeaderScroll);
                initMobileMenu();
                updateHeaderScroll();
            });
        </script>

        @stack('scripts')

    </body>
</html>
