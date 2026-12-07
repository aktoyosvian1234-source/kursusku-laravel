
@extends('layouts.app')

@section('title', 'Pendaftaran Kursus | KursusKu')

@section('content')

@php
    $loggedIn = auth()->check();
    $participant = $loggedIn ? auth()->user()->participant : null;
@endphp

<style>
    .enroll-page {
        background: #f4f8f7;
        min-height: 85vh;
        padding: 0 0 70px;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .enroll-container {
        max-width: 1000px;
    }

    /* HERO PENDAFTARAN */
    .enroll-heading {
        position: relative;
        padding: 4rem 0 3.5rem;
        margin-bottom: 35px;
        background:
            linear-gradient(
                90deg,
                rgba(227,245,241,.97) 0%,
                rgba(255,255,255,.93) 48%,
                rgba(255,244,214,.80) 100%
            ),
            url('/images/kursusku-hero.webp') right center / cover no-repeat;
        border-bottom: 1px solid #dcebe6;
    }

    .enroll-heading .container {
        position: relative;
        z-index: 1;
    }

    .enroll-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #0f766e;
        background: #e6f4f1;
        border: 1px solid #cce9e2;
        padding: 7px 13px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 800;
        letter-spacing: .5px;
        text-transform: uppercase;
        margin-bottom: 14px;
    }

    .enroll-heading h1 {
        color: #0b2e2b;
        font-size: clamp(30px, 4vw, 42px);
        font-weight: 850;
        letter-spacing: -1px;
        margin-bottom: 12px;
    }

    .enroll-heading p {
        color: #647570;
        font-size: 14px;
        line-height: 1.8;
        max-width: 650px;
        margin: 0;
    }

    /* KARTU FORMULIR */
    .enroll-card {
        background: #fff;
        border: 1px solid #e1eae7;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 12px 38px rgba(11, 46, 43, .07);
    }

    .enroll-card-header {
        background: linear-gradient(120deg, #0b2e2b, #0f4a44);
        padding: 27px 32px;
        color: #fff;
        position: relative;
        overflow: hidden;
    }

    .enroll-card-header::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 50%;
        right: -45px;
        top: -85px;
        box-shadow:
            0 0 0 22px rgba(255,255,255,.035),
            0 0 0 45px rgba(255,255,255,.025);
    }

    .enroll-card-header h2 {
        font-size: 20px;
        font-weight: 800;
        margin: 0 0 7px;
        position: relative;
        z-index: 1;
    }

    .enroll-card-header p {
        color: rgba(255,255,255,.76);
        font-size: 13px;
        margin: 0;
        position: relative;
        z-index: 1;
    }

    .enroll-card-body {
        padding: 32px;
    }

    /* BAGIAN FORMULIR */
    .enroll-section {
        margin-bottom: 30px;
    }

    .enroll-section-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        padding-bottom: 15px;
        margin-bottom: 20px;
        border-bottom: 1px solid #edf1ef;
    }

    .enroll-section-number {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e6f4f1;
        color: #0f766e;
        border-radius: 11px;
        font-size: 14px;
        font-weight: 850;
    }

    .enroll-section-heading h3 {
        color: #103b35;
        font-size: 15px;
        font-weight: 800;
        margin: 0 0 3px;
    }

    .enroll-section-heading p {
        color: #81908c;
        font-size: 12px;
        margin: 0;
    }

    .enroll-form .form-label {
        color: #263d38;
        font-size: 13px;
        font-weight: 750;
        margin-bottom: 8px;
    }

    .enroll-form .form-control,
    .enroll-form .form-select {
        min-height: 47px;
        border: 1px solid #dce7e3;
        border-radius: 10px;
        padding: 11px 14px;
        color: #183a34;
        font-size: 13px;
        background-color: #fff;
        box-shadow: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .enroll-form .form-control:focus,
    .enroll-form .form-select:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(15,118,110,.10);
    }

    .enroll-form .form-control[readonly] {
        background: #f1f6f4;
        color: #647570;
    }

    .enroll-form input[type="file"] {
        padding: 9px 12px;
    }

    .enroll-form .form-text,
    .enroll-help {
        display: block;
        color: #82908c;
        font-size: 11px;
        margin-top: 7px;
        line-height: 1.6;
    }

    .enroll-form .invalid-feedback {
        font-size: 11px;
        font-weight: 600;
    }

    /* INFORMASI */
    .enroll-info {
        background: #f0f8f6;
        border: 1px solid #d5eae4;
        color: #28594f;
        border-radius: 11px;
        padding: 14px 16px;
        font-size: 13px;
        line-height: 1.7;
        margin-bottom: 24px;
    }

    .enroll-info strong {
        color: #0b4b40;
    }

    .enroll-availability {
        border-radius: 11px;
        padding: 15px 17px;
        font-size: 13px;
        line-height: 1.7;
        margin-top: 15px;
        margin-bottom: 24px;
    }

    .enroll-availability strong {
        font-weight: 800;
    }

    .enroll-error-summary {
        border-radius: 11px;
        font-size: 13px;
        padding: 15px 18px;
    }

    .enroll-error-summary ul {
        padding-left: 20px;
        margin: 8px 0 0;
    }

    /* TOMBOL PENDAFTARAN */
    .enroll-submit {
        width: 100%;
        min-height: 51px;
        border: 0;
        border-radius: 11px;
        background: #fbbf24;
        color: #18352e;
        font-size: 14px;
        font-weight: 850;
        transition: .2s ease;
        box-shadow: 0 5px 14px rgba(251,191,36,.18);
    }

    .enroll-submit:hover {
        background: #e5a912;
        color: #102d27;
        transform: translateY(-1px);
        box-shadow: 0 8px 18px rgba(229,169,18,.23);
    }

    .enroll-footer-note {
        color: #87948f;
        text-align: center;
        font-size: 11px;
        line-height: 1.7;
        margin-top: 17px;
    }

    /* PANEL INFORMASI PENDAFTARAN */
    .enroll-side {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .enroll-side-card {
        background: #fff;
        border: 1px solid #e1eae7;
        border-radius: 16px;
        padding: 21px;
        box-shadow: 0 7px 22px rgba(11,46,43,.035);
    }

    .enroll-side-card h3 {
        color: #103b35;
        font-size: 14px;
        font-weight: 850;
        margin-bottom: 13px;
    }

    .enroll-step {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        margin-bottom: 15px;
    }

    .enroll-step:last-child {
        margin-bottom: 0;
    }

    .enroll-step-icon {
        width: 29px;
        height: 29px;
        flex: 0 0 29px;
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 9px;
        background: #e6f4f1;
        color: #0f766e;
        font-size: 12px;
        font-weight: 850;
    }

    .enroll-step strong {
        display: block;
        color: #29433c;
        font-size: 12px;
        margin-bottom: 3px;
    }

    .enroll-step span {
        display: block;
        color: #81908c;
        font-size: 11px;
        line-height: 1.6;
    }

    .enroll-security {
        background: #0b2e2b;
        border-radius: 16px;
        padding: 21px;
        color: #fff;
    }

    .enroll-security h3 {
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .enroll-security p {
        color: rgba(255,255,255,.72);
        font-size: 11px;
        line-height: 1.8;
        margin: 0;
    }

    /* RESPONSIVE */
    @media (max-width: 767px) {
        .enroll-page {
            padding: 0 0 45px;
        }

        .enroll-heading {
            padding: 2.5rem 0 2.25rem;
            margin-bottom: 25px;
            background-position: center;
        }

        .enroll-heading h1 {
            font-size: 29px;
        }

        .enroll-card-header {
            padding: 23px 21px;
        }

        .enroll-card-body {
            padding: 23px 19px;
        }

        .enroll-section {
            margin-bottom: 25px;
        }
    }
</style>

<div class="enroll-page">

    {{-- HERO PENDAFTARAN --}}
    <section class="enroll-heading">
        <div class="container enroll-container">

            <div class="enroll-eyebrow">
                <span>●</span> KursusKu Registration
            </div>

            <h1>Pendaftaran Kursus</h1>

            <p>
                Mulai perjalanan belajar dan tingkatkan kemampuan Anda
                melalui berbagai program kursus berkualitas di KursusKu.
            </p>

        </div>
    </section>

    <div class="container enroll-container">

        <div class="row g-4">

            {{-- FORM PENDAFTARAN --}}
            <div class="col-lg-8">
                <div class="enroll-card">

                    <div class="enroll-card-header">
                        <h2>Formulir Pendaftaran</h2>

                        <p>
                            @if ($loggedIn)
                                Pilih kursus tambahan untuk akun Anda.
                            @else
                                Lengkapi data diri dan buat akun untuk mengikuti kursus.
                            @endif
                        </p>
                    </div>

                    <div class="enroll-card-body">

                        @if ($loggedIn)
                            <div class="enroll-info">
                                Anda sedang login sebagai
                                <strong>{{ auth()->user()->name }}</strong>.
                                Silakan pilih kursus yang ingin diikuti.
                            </div>
                        @endif

                        <form method="POST"
                              action="{{ route('enrollments.preview') }}"
                              enctype="multipart/form-data"
                              class="enroll-form">

                            @csrf

                            {{-- BAGIAN 1: IDENTITAS --}}
                            <div class="enroll-section">

                                <div class="enroll-section-heading">
                                    <div class="enroll-section-number">01</div>
                                    <div>
                                        <h3>Identitas Peserta</h3>
                                        <p>Masukkan informasi pribadi peserta.</p>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="name" class="form-label">
                                        Nama Lengkap
                                    </label>

                                    <input type="text"
                                           id="name"
                                           name="name"
                                           value="{{ $loggedIn ? auth()->user()->name : old('name') }}"
                                           class="form-control @error('name') is-invalid @enderror"
                                           placeholder="Masukkan nama lengkap"
                                           autocomplete="name"
                                           {{ $loggedIn ? 'readonly' : 'required' }}>

                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        Alamat Email
                                    </label>

                                    <input type="email"
                                           id="email"
                                           name="email"
                                           value="{{ $loggedIn ? auth()->user()->email : old('email') }}"
                                           class="form-control @error('email') is-invalid @enderror"
                                           placeholder="nama@email.com"
                                           autocomplete="email"
                                           {{ $loggedIn ? 'readonly' : 'required' }}>

                                    @error('email')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- PASSWORD PESERTA BARU --}}
                                @guest
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="password" class="form-label">
                                                Buat Password
                                            </label>

                                            <input type="password"
                                                   id="password"
                                                   name="password"
                                                   class="form-control @error('password') is-invalid @enderror"
                                                   placeholder="Minimal 8 karakter"
                                                   autocomplete="new-password"
                                                   required>

                                            @error('password')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6">
                                            <label for="password_confirmation" class="form-label">
                                                Konfirmasi Password
                                            </label>

                                            <input type="password"
                                                   id="password_confirmation"
                                                   name="password_confirmation"
                                                   class="form-control"
                                                   placeholder="Ulangi password"
                                                   autocomplete="new-password"
                                                   required>
                                        </div>
                                    </div>
                                @endguest

                                <div class="mt-3 mb-3">
                                    <label for="phone" class="form-label">
                                        Nomor HP
                                    </label>

                                    <input type="text"
                                           id="phone"
                                           name="phone"
                                           value="{{ old('phone', $participant?->phone) }}"
                                           class="form-control @error('phone') is-invalid @enderror"
                                           placeholder="Contoh: 081234567890"
                                           autocomplete="tel"
                                           required>

                                    @error('phone')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <small class="enroll-help">
                                        Gunakan nomor HP aktif agar mudah dihubungi.
                                    </small>
                                </div>

                                <div class="mb-2">
                                    <label for="photo" class="form-label">
                                        Foto Peserta
                                        <span class="text-muted fw-normal">(Opsional)</span>
                                    </label>

                                    <input type="file"
                                           id="photo"
                                           name="photo"
                                           accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                           class="form-control @error('photo') is-invalid @enderror">

                                    <small class="enroll-help">
                                        Format JPG, JPEG, atau PNG. Ukuran maksimal 2 MB.
                                    </small>

                                    @error('photo')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                            </div>

                            {{-- BAGIAN 2: PILIH KURSUS --}}
                            <div class="enroll-section">

                                <div class="enroll-section-heading">
                                    <div class="enroll-section-number">02</div>
                                    <div>
                                        <h3>Pilihan Program Kursus</h3>
                                        <p>Pilih program yang ingin Anda ikuti.</p>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="course_id" class="form-label">
                                        Pilih Kursus
                                    </label>

                                    <select id="course_id"
                                            name="course_id"
                                            class="form-select @error('course_id') is-invalid @enderror"
                                            required>

                                        <option value="">-- Pilih Kursus --</option>

                                        @foreach ($courses as $course)
                                            <option value="{{ $course->id }}"
                                                @selected(old('course_id') == $course->id)>
                                                {{ $course->name }}
                                            </option>
                                        @endforeach

                                    </select>

                                    @error('course_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                {{-- INFORMASI KETERSEDIAAN KURSI --}}
                                <div id="availability"
                                     class="alert alert-secondary enroll-availability">
                                    Pilih kursus untuk melihat sisa kursi.
                                </div>

                            </div>

                            {{-- PESAN KESALAHAN --}}
                            @if ($errors->any())
                                <div class="alert alert-danger enroll-error-summary">
                                    <strong>Pendaftaran belum berhasil.</strong>
                                    Periksa kembali data yang Anda masukkan.

                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            {{-- TOMBOL SUBMIT --}}
                            <button class="btn enroll-submit" type="submit">
                                @if ($loggedIn)
                                    Daftar Kursus
                                @else
                                    Daftar dan Buat Akun
                                @endif
                            </button>

                            <div class="enroll-footer-note">
                                Dengan melanjutkan pendaftaran, pastikan seluruh
                                informasi yang Anda masukkan sudah benar.
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            {{-- PANEL INFORMASI PENDAFTARAN --}}
            <div class="col-lg-4">
                <div class="enroll-side">

                    <div class="enroll-side-card">
                        <h3>Alur Pendaftaran</h3>

                        <div class="enroll-step">
                            <div class="enroll-step-icon">1</div>
                            <div>
                                <strong>Lengkapi Identitas</strong>
                                <span>Isi informasi diri dan nomor HP yang aktif.</span>
                            </div>
                        </div>

                        <div class="enroll-step">
                            <div class="enroll-step-icon">2</div>
                            <div>
                                <strong>Pilih Program Kursus</strong>
                                <span>Tentukan kursus sesuai minat dan kebutuhan Anda.</span>
                            </div>
                        </div>

                        <div class="enroll-step">
                            <div class="enroll-step-icon">3</div>
                            <div>
                                <strong>Periksa Ketersediaan</strong>
                                <span>Pastikan kursi kursus masih tersedia.</span>
                            </div>
                        </div>

                        <div class="enroll-step">
                            <div class="enroll-step-icon">4</div>
                            <div>
                                <strong>Kirim Pendaftaran</strong>
                                <span>Kirim formulir untuk melanjutkan proses pendaftaran.</span>
                            </div>
                        </div>
                    </div>

                    <div class="enroll-side-card">
                        <h3>Persiapkan Sebelum Mendaftar</h3>

                        <div class="enroll-step">
                            <div class="enroll-step-icon">✓</div>
                            <div>
                                <strong>Data diri yang benar</strong>
                                <span>Pastikan nama dan email sesuai identitas Anda.</span>
                            </div>
                        </div>

                        <div class="enroll-step">
                            <div class="enroll-step-icon">✓</div>
                            <div>
                                <strong>Nomor HP aktif</strong>
                                <span>Gunakan nomor yang dapat dihubungi.</span>
                            </div>
                        </div>

                        <div class="enroll-step">
                            <div class="enroll-step-icon">✓</div>
                            <div>
                                <strong>Foto peserta</strong>
                                <span>Siapkan foto JPG atau PNG jika ingin mengunggahnya.</span>
                            </div>
                        </div>
                    </div>

                    <div class="enroll-security">
                        <h3>Informasi Pendaftaran</h3>
                        <p>
                            Periksa kembali informasi sebelum mengirim formulir.
                            Pastikan data yang dimasukkan benar agar proses
                            pendaftaran dapat berjalan dengan baik.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection
