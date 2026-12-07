
@extends('layouts.app')

@section('title', 'Detail ' . $course->code . ' | KursusKu')

@push('styles')
    @include('courses._theme')

    <style>
        .kc-detail-hero {
            position: relative;
            overflow: hidden;
        }

        .kc-hero-code {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: .65rem;
            margin-bottom: 1.2rem;
        }

        .kc-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
        }

        .kc-panel {
            border-radius: 20px;
        }

        .kc-panel-label {
            font-weight: 800;
            margin-bottom: 1.2rem;
        }

        .kc-facts {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .kc-facts > div {
            display: flex;
            flex-direction: column;
            gap: 7px;
            padding: 15px;
            min-width: 0;
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 13px;
        }

        .kc-facts small {
            color: rgba(255, 255, 255, .72);
            font-size: .78rem;
            font-weight: 600;
        }

        .kc-facts strong {
            color: #fff;
            font-size: .98rem;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kc-facts strong.yellow {
            color: #fbbf24;
        }

        .kc-detail {
            padding: 1.75rem;
            border-radius: 18px;
        }

        .kc-row {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1rem 0;
            border-bottom: 1px solid #edf2ef;
            font-size: .92rem;
        }

        .kc-row:first-child {
            padding-top: 0;
        }

        .kc-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .kc-row dt {
            flex: 0 0 165px;
            margin: 0;
            color: #71817c;
            font-weight: 700;
        }

        .kc-row dd {
            flex: 1;
            margin: 0;
            color: #173b34;
            font-weight: 700;
            overflow-wrap: anywhere;
            line-height: 1.65;
        }

        .kc-row-description dd {
            font-weight: 500;
            white-space: pre-line;
        }

        .kc-detail-heading {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-bottom: 1.25rem;
        }

        .kc-detail-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            color: #0f766e;
            background: #e6f4f1;
            border-radius: 12px;
            font-size: 1.15rem;
        }

        .kc-side-sticky {
            position: sticky;
            top: 100px;
        }

        .kc-danger {
            padding: 1.5rem;
            border: 1px solid #f5c2c2;
            border-top: 4px solid #dc2626;
            border-radius: 16px;
            background: #fffafa;
        }

        .kc-danger h3 {
            margin-bottom: .65rem;
            color: #991b1b;
            font-size: 1rem;
            font-weight: 800;
        }

        .kc-danger p {
            margin-bottom: 1.2rem;
            color: #7f4a4a;
            font-size: .85rem;
            line-height: 1.7;
        }

        .kc-danger-note {
            padding: .8rem;
            margin-bottom: 1.2rem;
            border-radius: 10px;
            background: #fff0f0;
            color: #8b3838;
            font-size: .78rem;
            line-height: 1.6;
        }

        .kc-action-card {
            padding: 1.5rem;
            border: 1px solid #e1eae7;
            border-radius: 16px;
            background: #fff;
        }

        .kc-action-card h3 {
            color: #103b34;
            font-size: 1rem;
            font-weight: 800;
        }

        .kc-action-card p {
            color: #667873;
            font-size: .85rem;
            line-height: 1.7;
        }

        .kc-btn-danger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: .75rem 1rem;
            border: 0;
            border-radius: 10px;
            background: #dc2626;
            color: #fff;
            font-size: .88rem;
            font-weight: 800;
            transition: .2s ease;
        }

        .kc-btn-danger:hover {
            background: #b91c1c;
            color: #fff;
            transform: translateY(-1px);
        }

        .kc-detail-back {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            color: #fff;
            font-size: .88rem;
            font-weight: 700;
            text-decoration: none;
            opacity: .9;
            margin-bottom: 1.5rem;
        }

        .kc-detail-back:hover {
            color: #fbbf24;
            opacity: 1;
        }

        @media (max-width: 991.98px) {
            .kc-side-sticky {
                position: static;
            }
        }

        @media (max-width: 575.98px) {
            .kc-detail {
                padding: 1.15rem;
            }

            .kc-facts {
                gap: 9px;
            }

            .kc-facts > div {
                padding: 12px;
            }

            .kc-row {
                flex-direction: column;
                gap: .35rem;
                padding: .85rem 0;
            }

            .kc-row dt {
                flex: auto;
                font-size: .8rem;
            }

            .kc-row dd {
                font-size: .9rem;
            }

            .kc-hero-actions {
                flex-direction: column;
            }

            .kc-hero-actions .kc-btn {
                width: 100%;
                justify-content: center;
                text-align: center;
            }
        }
    </style>
@endpush

@section('content')

@php
    $isAdmin = auth()->check() && auth()->user()->role === 'admin';
    $isOperator = auth()->check() && auth()->user()->role === 'operator';
    $canManageCourses = $isAdmin || $isOperator;
@endphp

<div class="kc-page">

    {{-- HERO DETAIL KURSUS --}}
    <section class="kc-hero kc-detail-hero">
        <div class="container">

            <a href="{{ route('courses.index') }}" class="kc-detail-back">
                <span aria-hidden="true">&larr;</span>
                Kembali ke Daftar Kursus
            </a>

            <div class="row align-items-center g-5">

                <div class="col-lg-7">

                    <div class="kc-hero-code">
                        <span class="kc-code">{{ $course->code }}</span>
                        <span class="kc-status {{ $course->status }}">
                            {{ ucfirst($course->status) }}
                        </span>
                    </div>

                    <h1 class="kc-title mb-3">
                        {{ $course->name }}
                    </h1>

                    <p class="kc-lead mb-4">
                        {{ $course->description ?: 'Belum ada deskripsi untuk kursus ini.' }}
                    </p>

                    <div class="kc-hero-actions">

                        @if ($canManageCourses)
                            <a href="{{ route('courses.edit', $course) }}"
                               class="kc-btn kc-btn-yellow">
                                Edit Kursus
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endif

                        <a href="{{ route('courses.index') }}"
                           class="kc-btn kc-btn-outline">
                            Kembali ke Daftar
                        </a>

                    </div>
                </div>

                {{-- RINGKASAN KURSUS --}}
                <div class="col-lg-5">
                    <div class="kc-panel">

                        <div class="kc-panel-label">
                            Ringkasan Kursus
                        </div>

                        <div class="kc-facts">

                            <div>
                                <small>Biaya Kursus</small>
                                <strong class="yellow">
                                    @if ($course->fee > 0)
                                        Rp {{ number_format($course->fee, 0, ',', '.') }}
                                    @else
                                        Gratis
                                    @endif
                                </strong>
                            </div>

                            <div>
                                <small>Kuota Peserta</small>
                                <strong>{{ $course->quota }} Peserta</strong>
                            </div>

                            <div>
                                <small>Tanggal Mulai</small>
                                <strong>
                                    {{ $course->start_date?->format('d/m/Y') ?? '-' }}
                                </strong>
                            </div>

                            <div>
                                <small>Status Kursus</small>
                                <strong>{{ ucfirst($course->status) }}</strong>
                            </div>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    {{-- KONTEN DETAIL --}}
    <section class="kc-body">
        <div class="container">

            <div class="row g-4">

                {{-- RINCIAN DATA KURSUS --}}
                <div class="col-lg-8">

                    <div class="kc-detail-heading">
                        <div class="kc-detail-icon">
                            <span aria-hidden="true">&#9776;</span>
                        </div>

                        <div>
                            <h2 class="kc-section-title mb-1">
                                Rincian Kursus
                            </h2>
                            <p class="text-muted small mb-0">
                                Informasi lengkap mengenai kursus yang dipilih.
                            </p>
                        </div>
                    </div>

                    <div class="kc-card kc-card-top kc-detail">

                        <dl class="mb-0">

                            <div class="kc-row">
                                <dt>Kode Kursus</dt>
                                <dd>{{ $course->code }}</dd>
                            </div>

                            <div class="kc-row">
                                <dt>Nama Kursus</dt>
                                <dd>{{ $course->name }}</dd>
                            </div>

                            <div class="kc-row kc-row-description">
                                <dt>Deskripsi</dt>
                                <dd>
                                    {{ $course->description ?: 'Belum ada deskripsi untuk kursus ini.' }}
                                </dd>
                            </div>

                            <div class="kc-row">
                                <dt>Biaya Kursus</dt>
                                <dd>
                                    @if ($course->fee > 0)
                                        Rp {{ number_format($course->fee, 0, ',', '.') }}
                                    @else
                                        Gratis
                                    @endif
                                </dd>
                            </div>

                            <div class="kc-row">
                                <dt>Kuota Peserta</dt>
                                <dd>{{ $course->quota }} peserta</dd>
                            </div>

                            <div class="kc-row">
                                <dt>Tanggal Mulai</dt>
                                <dd>
                                    {{ $course->start_date?->format('d/m/Y') ?? '-' }}
                                </dd>
                            </div>

                            <div class="kc-row">
                                <dt>Status Kursus</dt>
                                <dd>
                                    <span class="kc-status {{ $course->status }}">
                                        {{ ucfirst($course->status) }}
                                    </span>
                                </dd>
                            </div>

                            <div class="kc-row">
                                <dt>Dibuat Pada</dt>
                                <dd>
                                    {{ $course->created_at?->format('d/m/Y H:i') ?? '-' }}
                                </dd>
                            </div>

                            <div class="kc-row">
                                <dt>Diperbarui Pada</dt>
                                <dd>
                                    {{ $course->updated_at?->format('d/m/Y H:i') ?? '-' }}
                                </dd>
                            </div>

                        </dl>
                    </div>
                </div>

                {{-- PANEL AKSI --}}
                <div class="col-lg-4">

                    <div class="kc-side-sticky" style="padding-top: 3.3rem;">

                        @if ($isAdmin)

                            {{-- HANYA ADMIN YANG DAPAT MENGHAPUS --}}
                            <div class="kc-danger">

                                <h3>
                                    Hapus Kursus
                                </h3>

                                <p>
                                    Penghapusan kursus akan menghilangkan data
                                    kursus dari sistem. Pastikan Anda sudah
                                    memeriksa data sebelum melanjutkan.
                                </p>

                                <div class="kc-danger-note">
                                    <strong>Perhatian:</strong>
                                    Tindakan ini tidak dapat dibatalkan.
                                    Gunakan data kursus dummy untuk pengujian.
                                </div>

                                <form method="POST"
                                      action="{{ route('courses.destroy', $course) }}"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus kursus {{ $course->code }}? Tindakan ini tidak dapat dibatalkan.')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="kc-btn-danger w-100">
                                        Hapus Kursus
                                    </button>

                                </form>
                            </div>

                        @elseif ($isOperator)

                            <div class="kc-action-card">
                                <h3>Pengelolaan Kursus</h3>
                                <p>
                                    Anda dapat memperbarui informasi kursus
                                    melalui tombol Edit Kursus.
                                    Penghapusan kursus hanya dapat dilakukan
                                    oleh admin.
                                </p>

                                <a href="{{ route('courses.edit', $course) }}"
                                   class="kc-btn kc-btn-yellow w-100 justify-content-center">
                                    Edit Kursus
                                </a>
                            </div>

                        @else

                            <div class="kc-action-card">
                                <h3>Informasi Kursus</h3>
                                <p>
                                    Anda sedang melihat informasi lengkap
                                    kursus di KursusKu. Silakan kembali ke
                                    daftar kursus untuk melihat pilihan lainnya.
                                </p>

                                <a href="{{ route('courses.index') }}"
                                   class="kc-btn kc-btn-yellow w-100 justify-content-center">
                                    Lihat Kursus Lainnya
                                </a>
                            </div>

                        @endif

                    </div>
                </div>

            </div>
        </div>
    </section>

</div>
@endsection
