
@extends('layouts.app')

@section('title', $siteName . ' - Platform Pembelajaran Digital')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | PEMETAAN LOGO OTOMATIS KURSUS
    |--------------------------------------------------------------------------
    */

    $courseLogos = [
        'WEB-101' => ['icon' => '🌐', 'bg' => '#dbeafe', 'label' => 'Web Development'],
        'PHP-101' => ['icon' => '🐘', 'bg' => '#ede9fe', 'label' => 'PHP Programming'],
        'LRV-101' => ['icon' => '🚀', 'bg' => '#fee2e2', 'label' => 'Laravel Framework'],
        'SQL-101' => ['icon' => '🗄️', 'bg' => '#cffafe', 'label' => 'MySQL Database'],
        'UI-101' => ['icon' => '🎨', 'bg' => '#f3e8ff', 'label' => 'Bootstrap UI'],
        'JS-101' => ['icon' => '🟨', 'bg' => '#fef9c3', 'label' => 'JavaScript'],
        'AJAX-101' => ['icon' => '🔄', 'bg' => '#d1fae5', 'label' => 'jQuery & Ajax'],
        'WEB-102' => ['icon' => '💻', 'bg' => '#dbeafe', 'label' => 'Advanced Web'],
        'WEB-103' => ['icon' => '🖌️', 'bg' => '#fce7f3', 'label' => 'Web Design'],
        'PRG-101' => ['icon' => '🐍', 'bg' => '#fef3c7', 'label' => 'Python'],
        'PRG-102' => ['icon' => '⚙️', 'bg' => '#cffafe', 'label' => 'C++ Programming'],
        'DB-101' => ['icon' => '💾', 'bg' => '#ccfbf1', 'label' => 'Database'],
        'DB-102' => ['icon' => '📊', 'bg' => '#e0e7ff', 'label' => 'Advanced Database'],
        'DS-101' => ['icon' => '🖍️', 'bg' => '#fce7f3', 'label' => 'Graphic Design'],
        'DS-102' => ['icon' => '🧩', 'bg' => '#f3e8ff', 'label' => 'UI UX Design'],
        'NET-101' => ['icon' => '🌐', 'bg' => '#e0f2fe', 'label' => 'Computer Network'],
        'NET-102' => ['icon' => '📡', 'bg' => '#ccfbf1', 'label' => 'Network Administration'],
        'IT-101' => ['icon' => '📗', 'bg' => '#dcfce7', 'label' => 'Microsoft Excel'],
        'IT-102' => ['icon' => '📘', 'bg' => '#dbeafe', 'label' => 'Microsoft Word'],
        'SEC-101' => ['icon' => '🛡️', 'bg' => '#fee2e2', 'label' => 'Information Security'],
        'AI-101' => ['icon' => '🤖', 'bg' => '#ede9fe', 'label' => 'Artificial Intelligence'],
    ];
@endphp

<style>
    /* =========================================
       KURSUSKU - PREMIUM ELEGANT HOMEPAGE
    ========================================= */

    .home-page {
        --hp-dark: #0b2f2c;
        --hp-deep: #082521;
        --hp-green: #0f766e;
        --hp-teal: #14a394;
        --hp-gold: #fbbf24;
        --hp-gold-dark: #e9a90c;
        --hp-cream: #f8f6ef;
        --hp-white: #ffffff;
        --hp-muted: #71827d;
        --hp-border: #e5e9e2;
        background: var(--hp-cream);
        color: var(--hp-dark);
        overflow: hidden;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .home-page * {
        box-sizing: border-box;
    }

    /* =========================================
       HERO
    ========================================= */

    .hp-hero {
        position: relative;
        padding: 100px 0 105px;
        overflow: hidden;
        background:
            linear-gradient(
                90deg,
                rgba(248,246,239,.98) 0%,
                rgba(248,246,239,.95) 42%,
                rgba(248,246,239,.77) 100%
            ),
            url('/images/kursusku-hero.webp') center / cover no-repeat;
        border-bottom: 1px solid rgba(11,47,44,.08);
    }

    .hp-hero::before {
        content: "";
        position: absolute;
        width: 460px;
        height: 460px;
        right: -180px;
        top: -220px;
        border: 65px solid rgba(15,118,110,.07);
        border-radius: 50%;
        pointer-events: none;
    }

    .hp-hero::after {
        content: "";
        position: absolute;
        width: 260px;
        height: 260px;
        left: -140px;
        bottom: -170px;
        background: rgba(251,191,36,.09);
        border-radius: 50%;
        pointer-events: none;
    }

    .hp-hero-content {
        position: relative;
        z-index: 2;
        padding-right: 25px;
    }

    .hp-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 16px;
        margin-bottom: 27px;
        color: var(--hp-green);
        background: rgba(255,255,255,.8);
        border: 1px solid rgba(15,118,110,.17);
        border-radius: 50px;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .hp-eyebrow-dot {
        width: 8px;
        height: 8px;
        background: var(--hp-gold-dark);
        border-radius: 50%;
        box-shadow: 0 0 0 4px rgba(251,191,36,.17);
    }

    .hp-hero h1 {
        max-width: 690px;
        margin: 0 0 23px;
        color: var(--hp-dark);
        font-size: clamp(2.7rem, 5vw, 4.45rem);
        font-weight: 800;
        line-height: 1.13;
        letter-spacing: -.065em;
    }

    .hp-hero h1 span {
        display: inline-block;
        color: var(--hp-green);
    }

    .hp-hero-description {
        max-width: 560px;
        margin-bottom: 32px;
        color: #657a73;
        font-size: 15px;
        line-height: 1.95;
    }

    .hp-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 13px;
        align-items: center;
    }

    .hp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        min-height: 54px;
        padding: 14px 25px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 800;
        text-decoration: none;
        transition: all .25s ease;
    }

    .hp-btn-primary {
        color: var(--hp-dark);
        background: var(--hp-gold);
        border: 1px solid var(--hp-gold);
        box-shadow: 0 9px 23px rgba(217,153,0,.2);
    }

    .hp-btn-primary:hover {
        color: var(--hp-dark);
        background: var(--hp-gold-dark);
        border-color: var(--hp-gold-dark);
        transform: translateY(-3px);
        box-shadow: 0 13px 27px rgba(217,153,0,.28);
    }

    .hp-btn-outline {
        color: var(--hp-dark);
        background: rgba(255,255,255,.72);
        border: 1px solid rgba(11,47,44,.24);
    }

    .hp-btn-outline:hover {
        color: #fff;
        background: var(--hp-dark);
        border-color: var(--hp-dark);
        transform: translateY(-3px);
    }

    .hp-hero-note {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 27px;
        color: #71827d;
        font-size: 12px;
        font-weight: 600;
    }

    .hp-hero-note span {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        color: var(--hp-green);
        background: #e2eee7;
        border-radius: 50%;
        font-size: 12px;
    }

    /* HERO IMAGE */

    .hp-visual {
        position: relative;
        z-index: 2;
        max-width: 490px;
        margin-left: auto;
        padding: 13px;
        background: rgba(255,255,255,.94);
        border: 1px solid rgba(255,255,255,.9);
        border-radius: 22px;
        box-shadow: 0 30px 70px rgba(11,47,44,.17);
    }

    .hp-visual img {
        display: block;
        width: 100%;
        height: auto;
        min-height: 270px;
        object-fit: cover;
        border-radius: 14px;
    }

    .hp-floating-card {
        position: absolute;
        left: -35px;
        bottom: 32px;
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 15px 19px;
        background: #fff;
        border: 1px solid var(--hp-border);
        border-radius: 13px;
        box-shadow: 0 13px 32px rgba(11,47,44,.13);
    }

    .hp-floating-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 43px;
        height: 43px;
        color: var(--hp-dark);
        background: var(--hp-gold);
        border-radius: 11px;
        font-size: 19px;
        font-weight: 900;
    }

    .hp-floating-card strong {
        display: block;
        color: var(--hp-dark);
        font-size: 12px;
        font-weight: 800;
    }

    .hp-floating-card small {
        color: var(--hp-muted);
        font-size: 10px;
    }

    /* =========================================
       STATISTIK
    ========================================= */

    .hp-stats {
        position: relative;
        z-index: 3;
        padding: 27px 0;
        background: #fff;
        border-bottom: 1px solid var(--hp-border);
    }

    .hp-stat {
        display: flex;
        align-items: center;
        gap: 15px;
        height: 100%;
        padding: 12px 22px;
        border-right: 1px solid var(--hp-border);
    }

    .hp-stat-last {
        border-right: none;
    }

    .hp-stat-icon {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 48px;
        height: 48px;
        color: var(--hp-green);
        background: #edf5f0;
        border-radius: 13px;
        font-size: 21px;
        font-weight: 800;
    }

    .hp-stat strong {
        display: block;
        margin-bottom: 3px;
        color: var(--hp-dark);
        font-size: 17px;
        font-weight: 800;
    }

    .hp-stat span {
        color: var(--hp-muted);
        font-size: 11px;
    }

    /* =========================================
       SECTION UMUM
    ========================================= */

    .hp-section {
        padding: 88px 0;
    }

    .hp-heading {
        max-width: 670px;
        margin: 0 auto 48px;
        text-align: center;
    }

    .hp-section-label {
        display: inline-block;
        margin-bottom: 14px;
        color: var(--hp-green);
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .17em;
        text-transform: uppercase;
    }

    .hp-heading h2 {
        margin: 0 0 15px;
        color: var(--hp-dark);
        font-size: clamp(1.9rem, 3vw, 2.65rem);
        font-weight: 800;
        line-height: 1.25;
        letter-spacing: -.05em;
    }

    .hp-heading p {
        margin: 0;
        color: var(--hp-muted);
        font-size: 13px;
        line-height: 1.9;
    }

    /* =========================================
       KURSUS
    ========================================= */

    .hp-course-logo {
        display: flex;
        align-items: center;
        gap: 15px;
        min-height: 92px;
        padding: 15px 17px;
        margin-bottom: 22px;
        background: var(--hp-logo-bg, #edf5f0);
        border: 1px solid rgba(11,47,44,.06);
        border-radius: 12px;
    }

    .hp-course-logo-icon {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: center;
        width: 62px;
        height: 62px;
        background: rgba(255,255,255,.78);
        border: 1px solid rgba(11,47,44,.05);
        border-radius: 14px;
        font-size: 30px;
    }

    .hp-course-logo-info {
        min-width: 0;
    }

    .hp-course-logo-info strong {
        display: block;
        margin-bottom: 4px;
        color: var(--hp-dark);
        font-size: 13px;
        font-weight: 800;
    }

    .hp-course-logo-info span {
        display: block;
        color: var(--hp-muted);
        font-size: 10px;
        font-weight: 600;
        letter-spacing: .04em;
        text-transform: uppercase;
    }

    .hp-course-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 27px;
        background: #fff;
        border: 1px solid var(--hp-border);
        border-radius: 15px;
        transition: all .28s ease;
    }

    .hp-course-card:hover {
        transform: translateY(-7px);
        border-color: rgba(15,118,110,.3);
        box-shadow: 0 20px 42px rgba(11,47,44,.09);
    }

    .hp-course-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 23px;
    }

    .hp-course-code {
        padding: 8px 12px;
        color: var(--hp-gold);
        background: var(--hp-dark);
        border-radius: 6px;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .07em;
    }

    .hp-course-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 10px;
        color: #16734e;
        background: #e8f5ec;
        border-radius: 30px;
        font-size: 9px;
        font-weight: 800;
    }

    .hp-course-status::before {
        content: "";
        width: 6px;
        height: 6px;
        background: #22a06b;
        border-radius: 50%;
    }

    .hp-course-card h3 {
        margin: 0 0 12px;
        color: var(--hp-dark);
        font-size: 18px;
        font-weight: 800;
        line-height: 1.5;
    }

    .hp-course-card p {
        flex-grow: 1;
        margin: 0 0 24px;
        color: var(--hp-muted);
        font-size: 12px;
        line-height: 1.9;
    }

    .hp-course-link {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 16px;
        color: var(--hp-green);
        border-top: 1px solid #edf0eb;
        font-size: 12px;
        font-weight: 800;
        text-decoration: none;
    }

    .hp-course-link:hover {
        color: var(--hp-dark);
    }

    .hp-course-link span {
        font-size: 20px;
        transition: transform .2s ease;
    }

    .hp-course-link:hover span {
        transform: translateX(5px);
    }

    .hp-all-courses {
        margin-top: 40px;
        text-align: center;
    }

    .hp-empty {
        padding: 50px 25px;
        background: #fff;
        border: 1px dashed #cbd9d1;
        border-radius: 15px;
        text-align: center;
    }

    .hp-empty-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        margin: 0 auto 18px;
        color: var(--hp-green);
        background: #edf5f0;
        border-radius: 15px;
        font-size: 24px;
    }

    .hp-empty h3 {
        margin-bottom: 10px;
        color: var(--hp-dark);
        font-size: 18px;
        font-weight: 800;
    }

    .hp-empty p {
        color: var(--hp-muted);
        font-size: 13px;
        line-height: 1.8;
    }

    /* =========================================
       KEUNGGULAN
    ========================================= */

    .hp-benefits {
        background: #fff;
        border-top: 1px solid var(--hp-border);
        border-bottom: 1px solid var(--hp-border);
    }

    .hp-benefit-card {
        height: 100%;
        padding: 30px 27px;
        background: #faf9f4;
        border: 1px solid #eeece2;
        border-radius: 14px;
        transition: all .25s ease;
    }

    .hp-benefit-card:hover {
        transform: translateY(-6px);
        background: #fff;
        border-color: #d6e6dc;
        box-shadow: 0 15px 35px rgba(11,47,44,.07);
    }

    .hp-benefit-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 53px;
        height: 53px;
        margin-bottom: 22px;
        color: var(--hp-dark);
        background: #fcebb8;
        border-radius: 13px;
        font-size: 22px;
        font-weight: 800;
    }

    .hp-benefit-card h3 {
        margin-bottom: 11px;
        color: var(--hp-dark);
        font-size: 15px;
        font-weight: 800;
    }

    .hp-benefit-card p {
        margin: 0;
        color: var(--hp-muted);
        font-size: 12px;
        line-height: 1.9;
    }

    /* =========================================
       LANGKAH PENDAFTARAN
    ========================================= */

    .hp-steps {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .hp-step {
        position: relative;
        padding: 30px 27px;
        background: #fff;
        border: 1px solid var(--hp-border);
        border-radius: 14px;
        transition: all .25s ease;
    }

    .hp-step:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 32px rgba(11,47,44,.07);
    }

    .hp-step-number {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 46px;
        height: 46px;
        margin-bottom: 22px;
        color: var(--hp-dark);
        background: var(--hp-gold);
        border-radius: 12px;
        font-size: 15px;
        font-weight: 900;
    }

    .hp-step h3 {
        margin-bottom: 10px;
        color: var(--hp-dark);
        font-size: 15px;
        font-weight: 800;
    }

    .hp-step p {
        margin: 0;
        color: var(--hp-muted);
        font-size: 12px;
        line-height: 1.9;
    }

    /* =========================================
       CTA
    ========================================= */

    .hp-cta {
        position: relative;
        padding: 78px 0;
        overflow: hidden;
        background:
            radial-gradient(
                circle at 90% 10%,
                rgba(20,163,148,.2),
                transparent 35%
            ),
            var(--hp-dark);
    }

    .hp-cta::before {
        content: "";
        position: absolute;
        width: 300px;
        height: 300px;
        left: -130px;
        bottom: -190px;
        border: 45px solid rgba(251,191,36,.1);
        border-radius: 50%;
    }

    .hp-cta-content {
        position: relative;
        z-index: 1;
    }

    .hp-cta-label {
        display: inline-block;
        margin-bottom: 15px;
        color: var(--hp-gold);
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .17em;
        text-transform: uppercase;
    }

    .hp-cta h2 {
        max-width: 720px;
        margin: 0 auto 15px;
        color: #fff;
        font-size: clamp(1.9rem, 3vw, 2.7rem);
        font-weight: 800;
        line-height: 1.3;
        letter-spacing: -.045em;
    }

    .hp-cta p {
        max-width: 610px;
        margin: 0 auto 28px;
        color: rgba(255,255,255,.7);
        font-size: 13px;
        line-height: 1.9;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 991px) {
        .hp-hero {
            padding: 75px 0 85px;
            background-position: center;
        }

        .hp-hero-content {
            padding-right: 0;
        }

        .hp-visual {
            max-width: 550px;
            margin: 25px auto 0;
        }

        .hp-floating-card {
            left: 10px;
        }

        .hp-stat {
            padding: 12px 10px;
        }
    }

    @media (max-width: 767px) {
        .hp-hero {
            padding: 58px 0 65px;
        }

        .hp-hero h1 {
            font-size: 2.7rem;
        }

        .hp-hero-description {
            font-size: 13px;
        }

        .hp-visual img {
            min-height: 190px;
        }

        .hp-section {
            padding: 65px 0;
        }

        .hp-heading {
            margin-bottom: 34px;
        }

        .hp-steps {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .hp-stat {
            border-right: none;
        }

        .hp-stat strong {
            font-size: 15px;
        }

        .hp-cta {
            padding: 62px 0;
        }
    }

    @media (max-width: 420px) {
        .hp-hero h1 {
            font-size: 2.25rem;
        }

        .hp-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .hp-actions .hp-btn {
            width: 100%;
        }

        .hp-floating-card {
            bottom: 18px;
            padding: 11px 13px;
        }

        .hp-floating-icon {
            width: 37px;
            height: 37px;
        }

        .hp-stat-icon {
            width: 40px;
            height: 40px;
            font-size: 17px;
        }

        .hp-stat span {
            font-size: 10px;
        }

        .hp-course-logo {
            min-height: 80px;
            padding: 12px;
        }

        .hp-course-logo-icon {
            width: 54px;
            height: 54px;
            font-size: 26px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .home-page *,
        .home-page *::before,
        .home-page *::after {
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
        }
    }
</style>

<div class="home-page">

    {{-- HERO UTAMA --}}
    <section class="hp-hero">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-7">
                    <div class="hp-hero-content">

                        <div class="hp-eyebrow">
                            <span class="hp-eyebrow-dot"></span>
                            Platform Pembelajaran Digital
                        </div>

                        <h1>
                            Bangun Masa Depan dengan
                            <span>Skill Digital.</span>
                        </h1>

                        <p class="hp-hero-description">
                            Tingkatkan kemampuan teknologi melalui program
                            pembelajaran yang terstruktur. Mulai dari dasar
                            pemrograman hingga pengembangan aplikasi web
                            bersama {{ $siteName }}.
                        </p>

                        <div class="hp-actions">
                            <a href="{{ route('enrollments.create') }}"
                               class="hp-btn hp-btn-primary">
                                Mulai Pendaftaran <span>→</span>
                            </a>

                            <a href="#kursus"
                               class="hp-btn hp-btn-outline">
                                Jelajahi Kursus ↓
                            </a>
                        </div>

                        <div class="hp-hero-note">
                            <span>✓</span>
                            Pilih kursus, daftar, dan mulai perjalanan belajarmu.
                        </div>

                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="hp-visual">

                        <img src="{{ asset('images/hero-kursus.jpg') }}"
                             alt="Ilustrasi pembelajaran digital KursusKu">

                        <div class="hp-floating-card">
                            <div class="hp-floating-icon">✓</div>
                            <div>
                                <strong>Belajar Lebih Terarah</strong>
                                <small>Mulai dari dasar hingga mahir</small>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- STATISTIK --}}
    <section class="hp-stats">
        <div class="container">
            <div class="row g-2">

                <div class="col-6 col-lg-3">
                    <div class="hp-stat">
                        <div class="hp-stat-icon">▤</div>
                        <div>
                            <strong>{{ $featured->count() }}</strong>
                            <span>Kursus Dibuka</span>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="hp-stat">
                        <div class="hp-stat-icon">⌘</div>
                        <div>
                            <strong>Terstruktur</strong>
                            <span>Materi Pembelajaran</span>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="hp-stat">
                        <div class="hp-stat-icon">◷</div>
                        <div>
                            <strong>Fleksibel</strong>
                            <span>Waktu Belajar</span>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="hp-stat hp-stat-last">
                        <div class="hp-stat-icon">✓</div>
                        <div>
                            <strong>Online</strong>
                            <span>Pendaftaran Kursus</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- KURSUS PILIHAN --}}
    <section class="hp-section" id="kursus">
        <div class="container">

            <div class="hp-heading">
                <span class="hp-section-label">Program Pembelajaran</span>

                <h2>Temukan Kursus yang Tepat untukmu</h2>

                <p>
                    Kembangkan keterampilan digital melalui pilihan
                    program pembelajaran yang tersedia di KursusKu.
                    Temukan materi yang sesuai dengan tujuan belajarmu.
                </p>
            </div>

            <div class="row g-4">

                @forelse ($featured as $course)

                    @php
                        $logo = $courseLogos[$course->code] ?? [
                            'icon' => '🎓',
                            'bg' => '#e5eeea',
                            'label' => 'KursusKu Learning',
                        ];
                    @endphp

                    <div class="col-md-6 col-lg-4">
                        <article class="hp-course-card">

                            {{-- LOGO OTOMATIS KURSUS --}}
                            <div class="hp-course-logo"
                                 style="--hp-logo-bg: {{ $logo['bg'] }};">

                                <div class="hp-course-logo-icon"
                                     aria-hidden="true">
                                    {{ $logo['icon'] }}
                                </div>

                                <div class="hp-course-logo-info">
                                    <strong>{{ $logo['label'] }}</strong>
                                    <span>{{ $course->code }}</span>
                                </div>

                            </div>

                            <div class="hp-course-top">
                                <span class="hp-course-code">
                                    {{ $course->code }}
                                </span>

                                <span class="hp-course-status">
                                    Pendaftaran Dibuka
                                </span>
                            </div>

                            <h3>{{ $course->name }}</h3>

                            <p>
                                {{ $course->description ?: 'Pelajari materi secara bertahap dan tingkatkan keterampilan digital melalui program pembelajaran ini.' }}
                            </p>

                            <a href="{{ route('courses.show', $course) }}"
                               class="hp-course-link">
                                Lihat Detail Kursus
                                <span>→</span>
                            </a>

                        </article>
                    </div>

                @empty

                    <div class="col-12">
                        <div class="hp-empty">

                            <div class="hp-empty-icon">▤</div>

                            <h3>Belum Ada Kursus yang Dibuka</h3>

                            <p>
                                Saat ini belum ada program kursus yang tersedia
                                untuk pendaftaran. Silakan kunjungi kembali
                                halaman ini nanti.
                            </p>

                            <a href="{{ route('courses.index') }}"
                               class="hp-btn hp-btn-outline">
                                Lihat Daftar Kursus
                            </a>

                        </div>
                    </div>

                @endforelse

            </div>

            <div class="hp-all-courses">
                <a href="{{ route('courses.index') }}"
                   class="hp-btn hp-btn-outline">
                    Jelajahi Semua Kursus <span>→</span>
                </a>
            </div>

        </div>
    </section>

    {{-- KEUNGGULAN --}}
    <section class="hp-section hp-benefits">
        <div class="container">

            <div class="hp-heading">
                <span class="hp-section-label">Mengapa KursusKu?</span>

                <h2>Pengalaman Belajar yang Lebih Terarah</h2>

                <p>
                    KursusKu menghadirkan pengalaman pembelajaran teknologi
                    dengan materi yang terstruktur dan proses pendaftaran
                    yang praktis.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-4">
                    <div class="hp-benefit-card">

                        <div class="hp-benefit-icon">▤</div>

                        <h3>Materi Terstruktur</h3>

                        <p>
                            Materi pembelajaran disusun secara bertahap
                            agar peserta dapat memahami konsep mulai
                            dari tingkat dasar.
                        </p>

                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="hp-benefit-card">

                        <div class="hp-benefit-icon">⌘</div>

                        <h3>Fokus Teknologi</h3>

                        <p>
                            Kembangkan kemampuan di bidang pemrograman,
                            teknologi informasi, dan pengembangan
                            aplikasi web.
                        </p>

                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="hp-benefit-card">

                        <div class="hp-benefit-icon">✓</div>

                        <h3>Pendaftaran Praktis</h3>

                        <p>
                            Daftarkan diri melalui sistem online dengan
                            alur yang mudah diikuti dan informasi
                            pendaftaran yang terarah.
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- ALUR PENDAFTARAN --}}
    <section class="hp-section">
        <div class="container">

            <div class="hp-heading">
                <span class="hp-section-label">Mulai Perjalananmu</span>

                <h2>Tiga Langkah Menuju Pengalaman Belajar Baru</h2>

                <p>
                    Bergabung dengan KursusKu dapat dimulai melalui
                    proses pendaftaran yang sederhana.
                </p>
            </div>

            <div class="hp-steps">

                <div class="hp-step">
                    <div class="hp-step-number">01</div>

                    <h3>Pilih Program Kursus</h3>

                    <p>
                        Jelajahi pilihan program dan tentukan kursus
                        yang sesuai dengan kebutuhan serta tujuan belajarmu.
                    </p>
                </div>

                <div class="hp-step">
                    <div class="hp-step-number">02</div>

                    <h3>Lengkapi Pendaftaran</h3>

                    <p>
                        Isi formulir pendaftaran dengan informasi
                        yang benar dan pilih program yang diinginkan.
                    </p>
                </div>

                <div class="hp-step">
                    <div class="hp-step-number">03</div>

                    <h3>Ikuti Informasi Pendaftaran</h3>

                    <p>
                        Pantau informasi pendaftaran melalui akun
                        KursusKu dan ikuti proses selanjutnya.
                    </p>
                </div>

            </div>

        </div>
    </section>

    {{-- CTA --}}
    <section class="hp-cta">
        <div class="container text-center">
            <div class="hp-cta-content">

                <span class="hp-cta-label">
                    Wujudkan Potensi Digitalmu
                </span>

                <h2>
                    Saatnya Mengembangkan Kemampuan dan Meraih Peluang Baru
                </h2>

                <p>
                    Mulai langkahmu dalam dunia teknologi bersama KursusKu.
                    Temukan program pembelajaran yang sesuai dan kembangkan
                    kemampuan digitalmu mulai sekarang.
                </p>

                <a href="{{ route('enrollments.create') }}"
                   class="hp-btn hp-btn-primary">
                    Daftar Kursus Sekarang <span>→</span>
                </a>

            </div>
        </div>
    </section>

</div>

@endsection
