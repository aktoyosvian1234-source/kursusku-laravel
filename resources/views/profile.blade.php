@extends('layouts.app')

@section('title', 'Profil Saya | KursusKu')

@section('content')

<style>
    .kp-page {
        background: #f4f7f6;
        min-height: 85vh;
        padding: 40px 0 60px;
    }

    .kp-container {
        max-width: 1180px;
    }

    .kp-heading {
        color: #10302c;
        font-size: 26px;
        font-weight: 800;
    }

    .kp-muted {
        color: #82938f;
    }

    .kp-card {
        background: #fff;
        border: 1px solid #e4ece9;
        border-radius: 17px;
        box-shadow: 0 5px 20px rgba(16, 48, 44, .04);
        overflow: hidden;
    }

    .kp-profile-cover {
        background:
            radial-gradient(circle at 90% 10%, rgba(251,191,36,.25), transparent 25%),
            linear-gradient(115deg, #092e2a, #0f766e);
        padding: 30px;
        color: white;
    }

    .kp-avatar {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        background: #fbbf24;
        color: #10302c;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 25px;
        font-weight: 800;
        border: 4px solid rgba(255,255,255,.3);
        flex-shrink: 0;
        object-fit: cover;
    }

    .kp-profile-main {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .kp-name {
        color: #fff;
        font-size: 22px;
        font-weight: 800;
        margin: 0 0 5px;
        word-break: break-word;
    }

    .kp-role {
        display: inline-block;
        color: #fff;
        background: rgba(255,255,255,.16);
        border: 1px solid rgba(255,255,255,.2);
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }

    .kp-profile-body {
        padding: 25px;
    }

    .kp-section-title {
        color: #10302c;
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 16px;
    }

    .kp-info-item {
        background: #f8fbfa;
        border: 1px solid #edf2f0;
        padding: 13px 15px;
        border-radius: 11px;
        margin-bottom: 12px;
    }

    .kp-info-label {
        display: block;
        color: #91a09c;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 5px;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .kp-info-value {
        color: #24483f;
        font-size: 13px;
        font-weight: 700;
        word-break: break-word;
    }

    .kp-btn {
        border: 0;
        border-radius: 9px;
        padding: 11px 16px;
        font-size: 12px;
        font-weight: 750;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        text-decoration: none;
        transition: .2s;
        cursor: pointer;
    }

    .kp-btn-light {
        color: #42645b;
        background: #f1f6f4;
    }

    .kp-btn-light:hover {
        color: #0f766e;
        background: #e4f1ed;
    }

    /* Tombol kembali berwarna kuning */
    .kp-btn-back {
        color: #173b35;
        background: #fbbf24;
    }

    .kp-btn-back:hover {
        color: #173b35;
        background: #fcd34d;
        transform: translateY(-2px);
    }

    .kp-btn-primary {
        color: #fff;
        background: #0f766e;
    }

    .kp-btn-primary:hover {
        color: #fff;
        background: #115e59;
    }

    .kp-btn-danger {
        color: #b42318;
        background: #fff0ee;
    }

    .kp-btn-danger:hover {
        color: #fff;
        background: #dc3545;
    }

    .kp-stat {
        border: 1px solid #e8efec;
        border-radius: 12px;
        padding: 17px;
        background: #fff;
        height: 100%;
    }

    .kp-stat-number {
        font-size: 23px;
        font-weight: 800;
        color: #10302c;
    }

    .kp-stat-label {
        font-size: 11px;
        color: #82938f;
        font-weight: 650;
    }

    .kp-table {
        width: 100%;
        border-collapse: collapse;
    }

    .kp-table th {
        background: #f6f9f8;
        color: #668078;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 13px 15px;
        white-space: nowrap;
    }

    .kp-table td {
        color: #36574f;
        font-size: 12px;
        padding: 15px;
        border-bottom: 1px solid #edf2f0;
        vertical-align: middle;
    }

    .kp-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 750;
    }

    .kp-pending {
        background: #fff7df;
        color: #9a6b00;
    }

    .kp-confirmed {
        background: #e4f7ed;
        color: #16804a;
    }

    .kp-rejected {
        background: #ffeded;
        color: #c0392b;
    }

    .kp-empty {
        text-align: center;
        padding: 35px 15px;
        color: #82938f;
        font-size: 12px;
    }

    .kp-divider {
        border: 0;
        border-top: 1px solid #edf1ef;
        margin: 22px 0;
    }

    @media(max-width: 767px) {
        .kp-page {
            padding: 25px 0 40px;
        }

        .kp-profile-cover {
            padding: 23px 20px;
        }

        .kp-profile-body {
            padding: 20px;
        }

        .kp-name {
            font-size: 18px;
        }

        .kp-avatar {
            width: 62px;
            height: 62px;
            font-size: 21px;
        }
    }
</style>

@php
    $initials = collect(explode(' ', trim($user->name)))
        ->filter()
        ->take(2)
        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
        ->implode('');

    $roleLabel = match($user->role) {
        'admin' => 'Administrator',
        'operator' => 'Operator',
        default => 'Peserta Kursus',
    };

    $dashboardRoute = match($user->role) {
        'admin' => route('admin.dashboard'),
        'operator' => route('operator.dashboard'),
        default => route('home'),
    };

    $backLabel = in_array($user->role, ['admin', 'operator'])
        ? 'Kembali ke Dashboard'
        : 'Kembali ke Beranda';
@endphp

<div class="kp-page">
    <div class="container kp-container">

        <div class="d-flex flex-wrap justify-content-between
                    align-items-center gap-3 mb-4">

            <div>
                <h2 class="kp-heading mb-1">Profil Saya</h2>
                <p class="kp-muted small mb-0">
                    Kelola informasi akun dan pantau riwayat kursus Anda.
                </p>
            </div>

            <a href="{{ $dashboardRoute }}"
               class="kp-btn kp-btn-back">
                &larr; {{ $backLabel }}
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm small">
                {{ session('success') }}
            </div>
        @endif

        <div class="row g-4">

            {{-- Kolom Profil --}}
            <div class="col-lg-4">

                <div class="kp-card">

                    <div class="kp-profile-cover">

                        <div class="kp-profile-main">

                            @if($participant?->photo)
                                <img
                                    src="{{ asset('storage/' . $participant->photo) }}"
                                    alt="Foto Profil {{ $user->name }}"
                                    class="kp-avatar">
                            @else
                                <div class="kp-avatar">
                                    {{ $initials ?: 'U' }}
                                </div>
                            @endif

                            <div>
                                <h3 class="kp-name">
                                    {{ $user->name }}
                                </h3>

                                <span class="kp-role">
                                    {{ $roleLabel }}
                                </span>
                            </div>

                        </div>
                    </div>

                    <div class="kp-profile-body">

                        <h5 class="kp-section-title">
                            Informasi Akun
                        </h5>

                        <div class="kp-info-item">
                            <span class="kp-info-label">Nama Lengkap</span>
                            <div class="kp-info-value">{{ $user->name }}</div>
                        </div>

                        <div class="kp-info-item">
                            <span class="kp-info-label">Alamat Email</span>
                            <div class="kp-info-value">{{ $user->email }}</div>
                        </div>

                        <div class="kp-info-item">
                            <span class="kp-info-label">Nomor HP</span>
                            <div class="kp-info-value">
                                {{ $participant?->phone ?? '-' }}
                            </div>
                        </div>

                        <div class="kp-info-item">
                            <span class="kp-info-label">Status Akun</span>
                            <div class="kp-info-value">
                                <span class="kp-status kp-confirmed">
                                    Aktif
                                </span>
                            </div>
                        </div>

                        <hr class="kp-divider">

                        {{-- Semua role dapat mengelola profil sendiri --}}
                        <a href="{{ route('profile.edit') }}"
                           class="kp-btn kp-btn-light w-100 mb-2">
                            Edit Profil
                        </a>

                        <a href="{{ route('profile.password') }}"
                           class="kp-btn kp-btn-light w-100 mb-2">
                            Ganti Password
                        </a>

                        {{-- Pendaftaran kursus hanya untuk peserta --}}
                        @if($user->role === 'user')
                            <a href="{{ route('courses.index') }}"
                               class="kp-btn kp-btn-primary w-100 mb-2">
                                + Daftar Kursus Baru
                            </a>
                        @endif

                        {{-- Logout --}}
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                    class="kp-btn kp-btn-danger w-100">
                                Keluar dari Akun
                            </button>
                        </form>

                    </div>
                </div>
            </div>

            {{-- Kolom Riwayat Kursus --}}
            <div class="col-lg-8">

                @if($participant)

                    <div class="row g-3 mb-4">

                        <div class="col-4">
                            <div class="kp-stat">
                                <div class="kp-stat-number">
                                    {{ $stats['total'] }}
                                </div>
                                <div class="kp-stat-label">Total Kursus</div>
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="kp-stat">
                                <div class="kp-stat-number">
                                    {{ $stats['pending'] }}
                                </div>
                                <div class="kp-stat-label">Menunggu</div>
                            </div>
                        </div>

                        <div class="col-4">
                            <div class="kp-stat">
                                <div class="kp-stat-number">
                                    {{ $stats['confirmed'] }}
                                </div>
                                <div class="kp-stat-label">Dikonfirmasi</div>
                            </div>
                        </div>

                    </div>

                    <div class="kp-card">

                        <div class="kp-profile-body">

                            <div class="d-flex flex-wrap
                                        justify-content-between
                                        align-items-center gap-2 mb-3">

                                <div>
                                    <h5 class="kp-section-title mb-1">
                                        Riwayat Pendaftaran Kursus
                                    </h5>

                                    <p class="kp-muted small mb-0">
                                        Daftar kursus yang pernah Anda ikuti.
                                    </p>
                                </div>

                                <span class="kp-status kp-confirmed">
                                    {{ $stats['total'] }} Pendaftaran
                                </span>
                            </div>

                            @if($enrollments->count() > 0)

                                <div class="table-responsive">

                                    <table class="kp-table">

                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Kursus</th>
                                                <th>Tanggal Daftar</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach($enrollments as $index => $enrollment)

                                                <tr>
                                                    <td>{{ $index + 1 }}</td>

                                                    <td>
                                                        <strong>
                                                            {{ $enrollment->course?->name ?? 'Kursus tidak tersedia' }}
                                                        </strong>
                                                    </td>

                                                    <td>
                                                        {{ $enrollment->enrolled_at
                                                            ? \Carbon\Carbon::parse($enrollment->enrolled_at)->format('d M Y')
                                                            : $enrollment->created_at?->format('d M Y') }}
                                                    </td>

                                                    <td>
                                                        @if($enrollment->status === 'pending')
                                                            <span class="kp-status kp-pending">
                                                                Menunggu
                                                            </span>
                                                        @elseif($enrollment->status === 'confirmed')
                                                            <span class="kp-status kp-confirmed">
                                                                Dikonfirmasi
                                                            </span>
                                                        @else
                                                            <span class="kp-status kp-rejected">
                                                                Ditolak
                                                            </span>
                                                        @endif
                                                    </td>
                                                </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            @else

                                <div class="kp-empty">
                                    <div class="fs-1 mb-2">📚</div>

                                    <strong>Belum Ada Pendaftaran</strong>

                                    <p class="mb-3 mt-2">
                                        Anda belum mendaftar pada kursus apa pun.
                                    </p>

                                    @if($user->role === 'user')
                                        <a href="{{ route('courses.index') }}"
                                           class="kp-btn kp-btn-primary">
                                            Jelajahi Kursus
                                        </a>
                                    @endif
                                </div>

                            @endif

                        </div>
                    </div>

                @else

                    <div class="kp-card">
                        <div class="kp-profile-body text-center py-5">

                            <div class="fs-1 mb-3">👋</div>

                            <h5 class="kp-section-title">
                                Selamat Datang, {{ $user->name }}!
                            </h5>

                            <p class="kp-muted small mb-0">
                                Anda berhasil masuk ke akun KursusKu.
                            </p>

                        </div>
                    </div>

                @endif

            </div>
        </div>

    </div>
</div>

@endsection
