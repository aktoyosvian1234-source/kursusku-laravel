@extends('layouts.app')

@section('title', 'KursusKu - Bangun Skill Web Bersama KursusKu')

@section('content')

{{-- ===== Hero ===== --}}
<section class="kk-hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="kk-eyebrow">Belajar Web Lebih Terarah</span>

                <h1>
                    Bangun Skill Web Bersama
                    <span class="kk-hl">KursusKu</span>
                </h1>

                <p class="kk-hero-text">
                    Pelajari langkah demi langkah dari konsep dasar HTML, CSS,
                    logika pemrograman PHP, hingga arsitektur modern
                    menggunakan Laravel framework.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('enrollments.create') }}"
                       class="btn btn-kk-accent">
                        Daftar Kursus
                    </a>

                    <a href="#kursus"
                       class="btn btn-kk-outline">
                        Lihat Kursus
                    </a>
                </div>

                <div class="kk-points">
                    <div class="kk-point">
                        <strong>{{ $featured->count() }}</strong>
                        <span>Kursus Tersedia</span>
                    </div>

                    <div class="kk-point">
                        <strong>Bertahap</strong>
                        <span>Dari dasar sampai Laravel</span>
                    </div>

                    <div class="kk-point">
                        <strong>Tanpa Reload</strong>
                        <span>Cek kursi lewat Ajax</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="kk-hero-visual">
                    <img src="{{ asset('images/hero-kursus.jpg') }}"
                         alt="Ilustrasi kelas KursusKu"
                         class="kk-hero-img">
                </div>
            </div>
        </div>
    </div>
</section>


{{-- ===== Daftar Kursus ===== --}}
<section class="py-5" id="kursus">
    <div class="container">

        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <h2 class="kk-section-title">
                    Kursus Pilihan
                </h2>

                <p class="kk-section-sub mb-0">
                    Materi terstruktur yang dirancang bertahap
                    untuk mahasiswa dan pemula.
                </p>
            </div>

            <a href="{{ route('courses.index') }}"
               class="btn btn-kk-outline">
                Lihat Semua Kursus
            </a>
        </div>

        <div class="row g-4">

            @forelse ($featured as $course)

                <div class="col-md-6 col-lg-4">
                    <article class="kk-course-card h-100">

                        <span class="kk-course-code">
                            {{ $course->code }}
                        </span>

                        <h3>
                            {{ $course->name }}
                        </h3>

                        <p>
                            {{ $course->description ?: 'Informasi kursus segera tersedia.' }}
                        </p>

                        <a href="{{ route('courses.show', $course) }}"
                           class="btn btn-kk-outline mt-2">
                            Lihat Detail
                        </a>

                    </article>
                </div>

            @empty

                <div class="col-12">
                    <div class="alert alert-info text-center py-4">
                        <h5 class="fw-bold">
                            Belum Ada Kursus Tersedia
                        </h5>

                        <p class="mb-0">
                            Saat ini belum ada kursus yang dibuka
                            untuk pendaftaran. Silakan kunjungi kembali
                            halaman ini nanti.
                        </p>
                    </div>
                </div>

            @endforelse

        </div>

    </div>
</section>

@endsection
