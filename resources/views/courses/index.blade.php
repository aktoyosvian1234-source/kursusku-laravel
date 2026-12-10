
@extends('layouts.app')

@section('title', 'Daftar Kursus | KursusKu')

@push('styles')
    @include('courses._theme')

<style>
    /* =========================================
       TOOLBAR, PENCARIAN DAN FILTER
    ========================================= */

    .kc-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 1rem;
        align-items: center;
        justify-content: space-between;
        margin: 1.6rem 0 1.4rem;
        padding: 15px;
        background: #fff;
        border: 1px solid #e7eeeb;
        border-radius: 14px;
        box-shadow: 0 5px 18px rgba(11,46,43,.035);
    }

    .kc-search {
        position: relative;
        display: flex;
        align-items: center;
        gap: .5rem;
        flex: 1 1 280px;
        max-width: 520px;
    }

    .kc-search svg {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--kc-muted);
        pointer-events: none;
    }

    .kc-search input {
        flex: 1;
        min-width: 0;
        width: 100%;
        padding: .7rem 1rem .7rem 2.5rem;
        border-radius: 9px;
        border: 1.5px solid var(--kc-border);
        background: #fff;
        font-size: .92rem;
    }

    .kc-search input:focus {
        outline: 0;
        border-color: var(--kc-teal);
        box-shadow: 0 0 0 .22rem rgba(15,118,110,.15);
    }

    .kc-group {
        display: flex;
        flex-wrap: wrap;
        gap: .5rem;
        align-items: center;
    }

    .kc-pill {
        display: inline-block;
        border: 1.5px solid var(--kc-border);
        background: #fff;
        color: var(--kc-muted);
        font-weight: 700;
        font-size: .82rem;
        border-radius: 999px;
        padding: .42rem .95rem;
        cursor: pointer;
        text-decoration: none;
        transition: .2s ease;
    }

    .kc-pill:hover {
        color: var(--kc-dark);
        border-color: #b9ccc7;
    }

    .kc-pill.active {
        background: var(--kc-dark);
        border-color: var(--kc-dark);
        color: #fff;
    }

    .kc-view {
        display: inline-flex;
        background: #fff;
        border: 1.5px solid var(--kc-border);
        border-radius: 9px;
        padding: 3px;
    }

    .kc-view button {
        border: 0;
        background: transparent;
        font-weight: 700;
        font-size: .82rem;
        color: var(--kc-muted);
        padding: .35rem .85rem;
        border-radius: 6px;
        cursor: pointer;
    }

    .kc-view button.active {
        background: var(--kc-teal-soft);
        color: var(--kc-teal);
    }

    /* =========================================
       TOMBOL DASHBOARD
    ========================================= */

    .kc-dashboard-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 17px;
        border: 1.5px solid #eabf45;
        border-radius: 9px;
        color: #263b32;
        background: #f4d477;
        font-size: .88rem;
        font-weight: 800;
        text-decoration: none;
        transition: .2s ease;
    }

    .kc-dashboard-btn:hover {
        background: #eac45b;
        color: #1b3029;
        border-color: #eac45b;
        transform: translateY(-1px);
    }

    /* =========================================
       KARTU KURSUS
    ========================================= */

    .kc-page {
        background: #f4f8f7;
    }

    .kc-course {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 0 !important;
        overflow: hidden;
        border: 1px solid #e5eeea;
        border-radius: 16px;
        background: #fff;
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .kc-course:hover {
        transform: translateY(-6px);
        box-shadow: 0 18px 38px rgba(11,46,43,.13);
    }

    /* =========================================
       LOGO OTOMATIS KURSUS PADA KARTU
    ========================================= */

    .kc-course-logo {
        height: 180px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at 80% 20%, rgba(255,255,255,.55), transparent 35%),
            linear-gradient(135deg, var(--logo-bg), #ffffff);
    }

    .kc-course-logo::before {
        content: "";
        position: absolute;
        width: 190px;
        height: 190px;
        border: 1px solid rgba(15,46,43,.08);
        border-radius: 50%;
    }

    .kc-course-logo::after {
        content: "";
        position: absolute;
        width: 135px;
        height: 135px;
        border: 1px solid rgba(15,46,43,.06);
        border-radius: 50%;
    }

    .kc-logo-icon {
        width: 94px;
        height: 94px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 25px;
        background: rgba(255,255,255,.88);
        border: 1px solid rgba(255,255,255,.95);
        box-shadow: 0 12px 30px rgba(11,46,43,.10);
        font-size: 3.5rem;
        position: relative;
        z-index: 1;
        transition: transform .3s ease;
    }

    .kc-course:hover .kc-logo-icon {
        transform: scale(1.12) rotate(-4deg);
    }

    .kc-logo-label {
        position: absolute;
        bottom: 13px;
        left: 15px;
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: 1.5px;
        color: rgba(11,46,43,.65);
        text-transform: uppercase;
        z-index: 2;
    }

    .kc-course-content {
        display: flex;
        flex-direction: column;
        flex: 1;
        padding: 1.25rem;
    }

    .kc-course-content h3 {
        min-height: 3rem;
        font-size: 1.08rem;
        font-weight: 800;
        line-height: 1.4;
        margin: 1rem 0 .5rem;
    }

    .kc-course-content h3 a {
        color: var(--kc-dark);
        text-decoration: none;
    }

    .kc-course-content h3 a:hover {
        color: var(--kc-teal);
    }

    .kc-course-content p {
        color: #71817b;
        font-size: .86rem;
        line-height: 1.65;
        min-height: 4.5rem;
        margin-bottom: 0;
    }

    /* =========================================
       INFORMASI KURSUS
    ========================================= */

    .kc-course-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid #edf1ef;
    }

    .kc-course-info > div {
        padding: 11px 12px;
        background: #f5f9f7;
        border: 1px solid #edf2ef;
        border-radius: 10px;
    }

    .kc-course-info .wide {
        grid-column: 1 / -1;
    }

    .kc-course-info small {
        display: block;
        color: #82918b;
        font-size: .68rem;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 5px;
    }

    .kc-course-info strong {
        display: block;
        color: #263b32;
        font-size: .88rem;
        font-weight: 800;
    }

    .kc-fee {
        font-weight: 800;
        color: var(--kc-teal);
        white-space: nowrap;
    }

    /* =========================================
       TOMBOL AKSI KARTU KURSUS
    ========================================= */

    .kc-course-actions {
        display: flex;
        align-items: stretch;
        gap: 8px;
        flex-wrap: nowrap;
        margin-top: 1.2rem;
    }

    .kc-course-actions .kc-act {
        min-height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: .55rem .8rem;
        font-size: .76rem;
        font-weight: 800;
        border-radius: 8px;
        white-space: nowrap;
        text-align: center;
    }

    .kc-course-actions .detail {
        flex: 1;
        background: #0f766e;
        color: #fff;
        border-color: #0f766e;
    }

    .kc-course-actions .detail:hover {
        background: #0b5e57;
        color: #fff;
    }

    .kc-course-actions .edit {
        background: #fff8e6;
        color: #92400e;
        border-color: #f3d28a;
    }

    .kc-course-actions .edit:hover {
        background: #ffefc2;
        color: #92400e;
    }

    .kc-course-actions .del {
        background: #fff;
        color: #b91c1c;
        border-color: #f5b5b5;
    }

    .kc-course-actions .del:hover {
        background: #fef2f2;
        color: #b91c1c;
    }

    .kc-course-actions form {
        display: flex;
        margin: 0;
    }

    .kc-course-actions button {
        height: 100%;
        cursor: pointer;
    }

    /* =========================================
       TOMBOL UMUM
    ========================================= */

    .kc-act {
        font-size: .78rem;
        font-weight: 700;
        line-height: 1.2;
        padding: .42rem .85rem;
        border-radius: 8px;
        border: 1.5px solid;
        background: #fff;
        text-decoration: none;
        cursor: pointer;
    }

    .kc-act.detail {
        color: var(--kc-teal);
        border-color: #9cc3bb;
    }

    .kc-act.detail:hover {
        background: var(--kc-teal-soft);
        color: var(--kc-teal);
    }

    .kc-act.edit {
        color: #92400e;
        border-color: #f3d28a;
    }

    .kc-act.edit:hover {
        background: #fffbea;
        color: #92400e;
    }

    .kc-act.del {
        color: #b91c1c;
        border-color: #f5b5b5;
    }

    .kc-act.del:hover {
        background: #fef2f2;
    }

    /* =========================================
       TAMPILAN TABEL
    ========================================= */

    .kc-table {
        margin: 0;
    }

    .kc-table thead th {
        background: #f7fbfa;
        color: var(--kc-muted);
        font-size: .7rem;
        font-weight: 800;
        letter-spacing: .8px;
        text-transform: uppercase;
        padding: .95rem 1rem;
        border-bottom: 1px solid var(--kc-border);
        white-space: nowrap;
    }

    .kc-table tbody td {
        padding: 1.05rem 1rem;
        border-color: #eef3f1;
        vertical-align: middle;
    }

    .kc-table tbody tr:hover {
        background: #fafdfc;
    }

    .kc-name {
        font-weight: 700;
        color: var(--kc-dark);
        text-decoration: none;
    }

    .kc-name:hover {
        color: var(--kc-teal);
        text-decoration: underline;
    }

    .kc-sub {
        font-size: .8rem;
        color: var(--kc-muted);
    }

    .kc-acts {
        display: flex;
        flex-wrap: wrap;
        gap: .4rem;
    }

    /* =========================================
       LOGO KURSUS PADA TABEL
    ========================================= */

    .kc-table-course {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 210px;
    }

    .kc-table-logo {
        width: 46px;
        height: 46px;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 1.5rem;
        border: 1px solid rgba(15,46,43,.06);
        box-shadow: 0 3px 9px rgba(11,46,43,.06);
        transition: transform .2s ease;
    }

    .kc-table tbody tr:hover .kc-table-logo {
        transform: scale(1.08);
    }

    .kc-table-course-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
    }

    .kc-table-course-info .kc-name {
        line-height: 1.3;
    }

    /* =========================================
       EMPTY STATE
    ========================================= */

    .kc-empty {
        text-align: center;
        padding: 4rem 1.5rem;
    }

    .kc-empty-icon {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        margin: 0 auto 1rem;
        display: grid;
        place-items: center;
        background: var(--kc-teal-soft);
        color: var(--kc-teal);
        font-size: 2rem;
        font-weight: 800;
    }

    /* =========================================
       INFORMASI DATA
    ========================================= */

    .kc-foot {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .5rem;
        padding: .9rem 0 0;
        font-size: .82rem;
        color: var(--kc-muted);
    }

    /* =========================================
       PAGINATION
    ========================================= */

    .kc-pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-top: 1.35rem;
        padding-bottom: .5rem;
    }

    .kc-pagination nav {
        display: flex;
        justify-content: center;
        width: 100%;
    }

    .kc-pagination .pagination {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;
        gap: 5px;
        margin: 0;
    }

    .kc-pagination .page-item {
        margin: 0;
    }

    .kc-pagination .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 31px;
        height: 31px;
        padding: 0 9px;
        border: 1px solid #e4ece9;
        border-radius: 7px !important;
        background: #fff;
        color: #52635e;
        font-size: .74rem;
        font-weight: 600;
        line-height: 1;
        box-shadow: none;
        transition: background .2s ease,
                    color .2s ease,
                    border-color .2s ease;
    }

    .kc-pagination .page-link:hover {
        background: #edf7f4;
        border-color: #0f766e;
        color: #0f766e;
    }

    .kc-pagination .page-item.active .page-link {
        background: #0f766e;
        border-color: #0f766e;
        color: #fff;
        font-weight: 700;
        box-shadow: 0 2px 5px rgba(15,118,110,.15);
    }

    .kc-pagination .page-item:first-child .page-link,
    .kc-pagination .page-item:last-child .page-link {
        min-width: 58px;
        padding: 0 9px;
        font-size: .70rem;
        font-weight: 600;
    }

    .kc-pagination .page-item.disabled .page-link {
        background: #f8faf9;
        border-color: #edf1ef;
        color: #a6b1ad;
        opacity: .85;
        cursor: not-allowed;
    }

    .kc-pagination .page-link:focus {
        box-shadow: 0 0 0 .15rem rgba(15,118,110,.13);
    }

    .kc-section-title {
        font-weight: 800;
        color: #0b2e2b;
    }

    /* =========================================
       RESPONSIVE
    ========================================= */

    @media (max-width: 576px) {
        .kc-course-logo {
            height: 165px;
        }

        .kc-course-content {
            padding: 1rem;
        }

        .kc-toolbar {
            padding: 12px;
        }

        .kc-pagination .pagination {
            gap: 3px;
        }

        .kc-pagination .page-link {
            min-width: 27px;
            height: 28px;
            padding: 0 6px;
            font-size: .69rem;
        }

        .kc-pagination .page-item:first-child .page-link,
        .kc-pagination .page-item:last-child .page-link {
            min-width: 49px;
            font-size: .66rem;
        }

        .kc-table-course {
            min-width: 185px;
            gap: 9px;
        }

        .kc-table-logo {
            width: 40px;
            height: 40px;
            font-size: 1.3rem;
        }
    }

    @media (max-width: 380px) {
        .kc-course-actions {
            gap: 5px;
        }

        .kc-course-actions .kc-act {
            padding: .5rem .55rem;
            font-size: .69rem;
        }
    }

</style>
@endpush


@section('content')

@php
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';

    $isOperator = auth()->check() && auth()->user()->role === 'operator';

    $canManageCourses = $isAdmin || $isOperator;

    /*
    |--------------------------------------------------------------------------
    | LOGO OTOMATIS SETIAP KURSUS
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

    if ($isAdmin) {
        $dashboardRoute = route('admin.dashboard');
    } elseif ($isOperator) {
        $dashboardRoute = route('operator.dashboard');
    } else {
        $dashboardRoute = null;
    }
@endphp

<div class="kc-page">

    {{-- HERO --}}
    <section class="kc-hero">
        <div class="container">

            <div class="row align-items-center g-5">

                <div class="col-lg-7">

                    <div class="kc-eyebrow">Manajemen Kursus</div>

                    <h1 class="kc-title mt-3 mb-3">
                        Kelola Kursus <mark>KursusKu</mark>
                    </h1>

                    <p class="kc-lead mb-4">
                        Lihat detail kursus dan kelola data sesuai hak akses Anda.
                        Semua data tersimpan di MySQL dan dibaca melalui Eloquent.
                    </p>

                    <div class="d-flex flex-wrap gap-3">

                        @if ($dashboardRoute)
                            <a href="{{ $dashboardRoute }}"
                               class="kc-dashboard-btn">
                                &larr; Kembali ke Dashboard
                            </a>
                        @endif

                        @if ($canManageCourses)
                            <a href="{{ route('courses.create') }}"
                               class="kc-btn kc-btn-yellow">
                                Tambah Kursus <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif

                        <a href="#daftar" class="kc-btn kc-btn-outline">
                            Lihat Daftar
                        </a>

                    </div>

                    <div class="kc-stats">

                        <div class="kc-stat">
                            <strong>{{ $stats['total'] }}</strong>
                            <span>Total kursus</span>
                        </div>

                        <div class="kc-stat">
                            <strong>{{ $stats['open'] }}</strong>
                            <span>Pendaftaran open</span>
                        </div>

                        <div class="kc-stat">
                            <strong>{{ $stats['draft'] }}</strong>
                            <span>Masih draft</span>
                        </div>

                        <div class="kc-stat">
                            <strong>{{ $stats['closed'] }}</strong>
                            <span>Sudah ditutup</span>
                        </div>

                    </div>
                </div>

                <div class="col-lg-5 d-none d-lg-block">

                    <div class="kc-panel">

                        <div class="kc-panel-label">Kursus Terbaru</div>

                        @forelse ($courses->take(3) as $latest)

                            <a href="{{ route('courses.show', $latest) }}"
                               class="kc-mini">

                                <span class="kc-code">
                                    {{ $latest->code }}
                                </span>

                                <span>
                                    <span class="kc-mini-name d-block">
                                        {{ $latest->name }}
                                    </span>

                                    <span class="kc-mini-sub">
                                        {{ $latest->start_date->format('d/m/Y') }}
                                        &middot;
                                        {{ ucfirst($latest->status) }}
                                    </span>
                                </span>

                            </a>

                        @empty

                            <p class="mb-0" style="color: rgba(255,255,255,.7);">
                                Belum ada kursus. Tambahkan yang pertama.
                            </p>

                        @endforelse

                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- DAFTAR KURSUS --}}
    <section class="kc-body" id="daftar">

        <div class="container">

            <h2 class="kc-section-title">Semua Kursus</h2>

            <p class="kc-section-sub">
                Materi terstruktur yang dirancang bertahap untuk mahasiswa dan pemula.
            </p>

            @if ($courses->isEmpty())

                <div class="kc-card kc-card-top kc-empty mt-4">

                    <div class="kc-empty-icon">?</div>

                    <h3 class="h5 fw-bold mb-1">
                        {{ ($q || $status) ? 'Tidak ada kursus yang cocok.' : 'Belum ada data kursus.' }}
                    </h3>

                    <p class="text-muted mb-4">
                        {{ ($q || $status) ? 'Coba kata kunci atau filter status yang lain.' : 'Mulai dengan menambahkan kursus pertama Anda.' }}
                    </p>

                    @if (!$q && !$status)

                        @if ($canManageCourses)
                            <a href="{{ route('courses.create') }}"
                               class="kc-btn kc-btn-yellow">
                                Tambah Kursus
                            </a>
                        @endif

                    @else

                        <a href="{{ route('courses.index') }}"
                           class="kc-btn kc-btn-yellow">
                            Tampilkan Semua Kursus
                        </a>

                    @endif

                </div>

            @else

                {{-- TOOLBAR --}}
                <div class="kc-toolbar">

                    <form action="{{ route('courses.index') }}"
                          method="GET"
                          class="kc-search">

                        <svg width="16" height="16"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2.2"
                             stroke-linecap="round">
                            <circle cx="11" cy="11" r="7"/>
                            <path d="m20 20-3.5-3.5"/>
                        </svg>

                        <input type="search"
                               name="q"
                               value="{{ $q }}"
                               placeholder="Cari kode atau nama kursus...">

                        @if ($status)
                            <input type="hidden"
                                   name="status"
                                   value="{{ $status }}">
                        @endif

                        <button type="submit" class="kc-act detail">
                            Cari
                        </button>

                    </form>


                    {{-- FILTER STATUS --}}
                    <div class="kc-group">

                        <a href="{{ route('courses.index', ['q' => $q]) }}"
                           class="kc-pill {{ !$status ? 'active' : '' }}">
                            Semua
                        </a>

                        @foreach (['open', 'draft', 'closed'] as $filter)

                            <a href="{{ route('courses.index', ['q' => $q, 'status' => $filter]) }}"
                               class="kc-pill {{ $status === $filter ? 'active' : '' }}">
                                {{ ucfirst($filter) }}
                            </a>

                        @endforeach

                    </div>


                    {{-- PILIHAN TAMPILAN --}}
                    <div class="kc-view" id="kcViews">

                        <button type="button" data-view="grid">
                            Kartu
                        </button>

                        <button type="button" data-view="table">
                            Tabel
                        </button>

                    </div>

                </div>


                {{-- TAMPILAN KARTU --}}
                <div class="row g-4" id="kcGrid">

                    @foreach ($courses as $course)

                        @php
                            $logo = $courseLogos[$course->code] ?? [
                                'icon' => '🎓',
                                'bg' => '#e5eeea',
                                'label' => 'KursusKu Learning',
                            ];
                        @endphp

                        <div class="col-md-6 col-lg-4 col-xl-3">

                            <article class="kc-card kc-card-top kc-course">

                                <div class="kc-course-logo"
                                     style="--logo-bg: {{ $logo['bg'] }};">

                                    <div class="kc-logo-icon" aria-hidden="true">
                                        {{ $logo['icon'] }}
                                    </div>

                                    <span class="kc-logo-label">
                                        {{ $logo['label'] }}
                                    </span>

                                </div>

                                <div class="kc-course-content">

                                    <div class="d-flex justify-content-between align-items-center gap-2">

                                        <span class="kc-code">
                                            {{ $course->code }}
                                        </span>

                                        <span class="kc-status {{ $course->status }}">
                                            {{ ucfirst($course->status) }}
                                        </span>

                                    </div>

                                    <h3>
                                        <a href="{{ route('courses.show', $course) }}">
                                            {{ $course->name }}
                                        </a>
                                    </h3>

                                    <p>
                                        {{ $course->description
                                            ? \Illuminate\Support\Str::limit($course->description, 90)
                                            : 'Pelajari materi dan keterampilan baru melalui kursus ini.' }}
                                    </p>


                                    <div class="kc-course-info">

                                        <div>
                                            <small>Biaya Kursus</small>
                                            <strong class="kc-fee">
                                                @if ($course->fee > 0)
                                                    Rp {{ number_format($course->fee, 0, ',', '.') }}
                                                @else
                                                    Gratis
                                                @endif
                                            </strong>
                                        </div>

                                        <div>
                                            <small>Kuota Peserta</small>
                                            <strong>
                                                {{ $course->quota }} Peserta
                                            </strong>
                                        </div>

                                        <div class="wide">
                                            <small>Tanggal Mulai</small>
                                            <strong>
                                                {{ $course->start_date->format('d F Y') }}
                                            </strong>
                                        </div>

                                    </div>

                                    
                                    <div class="kc-course-actions">

                                        <a href="{{ route('courses.show', $course) }}"
                                           class="kc-act detail">
                                            Lihat Detail
                                        </a>

                                        @if ($canManageCourses)
                                            <a href="{{ route('courses.edit', $course) }}"
                                               class="kc-act edit">
                                                Edit
                                            </a>
                                        @endif

                                        @if ($isAdmin)
                                            <form method="POST"
                                                  action="{{ route('courses.destroy', $course) }}"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus kursus ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="kc-act del">
                                                    Hapus
                                                </button>

                                            </form>
                                        @endif

                                    </div>

                                </div>

                            </article>

                        </div>

                    @endforeach

                </div>


                {{-- TAMPILAN TABEL --}}
                <div class="kc-card kc-card-top overflow-hidden d-none"
                     id="kcTable">

                    <div class="table-responsive">

                        <table class="table kc-table">

                            <thead>
                                <tr>
                                    <th class="ps-4">Kode</th>
                                    <th>Nama Kursus</th>
                                    <th class="text-end">Biaya</th>
                                    <th class="text-center">Kuota</th>
                                    <th>Mulai</th>
                                    <th>Status</th>
                                    <th class="pe-4">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($courses as $course)

                                    @php
                                        $logo = $courseLogos[$course->code] ?? [
                                            'icon' => '🎓',
                                            'bg' => '#e5eeea',
                                            'label' => 'KursusKu Learning',
                                        ];
                                    @endphp

                                    <tr>

                                        <td class="ps-4">
                                            <span class="kc-code">
                                                {{ $course->code }}
                                            </span>
                                        </td>

                                        {{-- NAMA KURSUS + LOGO --}}
                                        <td>

                                            <div class="kc-table-course">

                                                <div class="kc-table-logo"
                                                     style="background: {{ $logo['bg'] }};"
                                                     title="{{ $logo['label'] }}"
                                                     aria-hidden="true">

                                                    {{ $logo['icon'] }}

                                                </div>

                                                <div class="kc-table-course-info">

                                                    <a class="kc-name"
                                                       href="{{ route('courses.show', $course) }}">
                                                        {{ $course->name }}
                                                    </a>

                                                    @if ($course->description)
                                                        <div class="kc-sub">
                                                            {{ \Illuminate\Support\Str::limit($course->description, 60) }}
                                                        </div>
                                                    @endif

                                                </div>

                                            </div>

                                        </td>

                                        <td class="text-end kc-fee">
                                            @if ($course->fee > 0)
                                                Rp {{ number_format($course->fee, 0, ',', '.') }}
                                            @else
                                                Gratis
                                            @endif
                                        </td>

                                        <td class="text-center fw-semibold">
                                            {{ $course->quota }}
                                        </td>

                                        <td class="text-nowrap">
                                            {{ $course->start_date->format('d/m/Y') }}
                                        </td>

                                        <td>
                                            <span class="kc-status {{ $course->status }}">
                                                {{ ucfirst($course->status) }}
                                            </span>
                                        </td>

                                        <td class="pe-4">

                                            <div class="kc-acts">

                                                <a href="{{ route('courses.show', $course) }}"
                                                   class="kc-act detail">
                                                    Detail
                                                </a>

                                                @if ($canManageCourses)
                                                    <a href="{{ route('courses.edit', $course) }}"
                                                       class="kc-act edit">
                                                        Edit
                                                    </a>
                                                @endif

                                                @if ($isAdmin)

                                                    <form method="POST"
                                                          action="{{ route('courses.destroy', $course) }}"
                                                          onsubmit="return confirm('Hapus kursus ini?')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="kc-act del">
                                                            Hapus
                                                        </button>

                                                    </form>

                                                @endif

                                            </div>

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>


                {{-- INFORMASI DATA --}}
                <div class="kc-foot">

                    <span>
                        Menampilkan
                        <strong>{{ $courses->firstItem() ?? 0 }}</strong>
                        -
                        <strong>{{ $courses->lastItem() ?? 0 }}</strong>
                        dari
                        <strong>{{ $courses->total() }}</strong>
                        kursus
                    </span>

                    <span>
                        Diurutkan dari data terbaru
                    </span>

                </div>


                {{-- PAGINATION --}}
                <div class="kc-pagination">
                    {{ $courses->appends(request()->query())->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>

            @endif

        </div>

    </section>

</div>

@endsection


@push('scripts')

<script>
    (function () {

        const views = document.querySelectorAll('#kcViews button');
        const tableBox = document.getElementById('kcTable');
        const gridBox = document.getElementById('kcGrid');

        if (!tableBox || !gridBox) return;

        function setView(view) {

            gridBox.classList.toggle('d-none', view !== 'grid');
            tableBox.classList.toggle('d-none', view !== 'table');

            views.forEach(button => {
                button.classList.toggle(
                    'active',
                    button.dataset.view === view
                );
            });

            try {
                localStorage.setItem('kc-course-view', view);
            } catch (e) {}

        }

        views.forEach(button => {

            button.addEventListener('click', function () {
                setView(this.dataset.view);
            });

        });

        let saved = 'grid';

        try {
            saved = localStorage.getItem('kc-course-view') || 'grid';
        } catch (e) {}

        setView(saved === 'table' ? 'table' : 'grid');

    })();
</script>

@endpush
