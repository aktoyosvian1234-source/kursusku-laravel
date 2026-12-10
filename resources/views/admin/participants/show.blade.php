
@extends('layouts.admin')

@section('title', 'Detail Peserta | KursusKu')
@section('page-heading', 'Detail Peserta')

@section('content')

<style>
    .detail-welcome {
        background: linear-gradient(120deg, #0b2f2c, #0f766e);
        color: white;
        border-radius: 18px;
        padding: 27px 30px;
        margin-bottom: 25px;
    }

    .detail-welcome h2 {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .detail-welcome p {
        font-size: 12px;
        color: rgba(255,255,255,.75);
        margin: 0;
    }

    .detail-card {
        background: white;
        border: 1px solid #e7eeeb;
        border-radius: 16px;
        padding: 23px;
        height: 100%;
    }

    .detail-card-title {
        color: #0b2f2c;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .detail-profile {
        text-align: center;
        padding: 15px 10px 22px;
    }

    .detail-avatar {
        width: 105px;
        height: 105px;
        border-radius: 50%;
        background: #ccfbf1;
        color: #0f766e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
        font-weight: 800;
        object-fit: cover;
        border: 4px solid #e6f5f1;
        margin: 0 auto 15px;
    }

    .detail-name {
        color: #173e37;
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .detail-email {
        color: #91a29d;
        font-size: 12px;
        word-break: break-word;
    }

    .detail-badge {
        display: inline-block;
        background: #e4f7ed;
        color: #16804a;
        border-radius: 20px;
        padding: 6px 12px;
        font-size: 10px;
        font-weight: 800;
        margin-top: 12px;
    }

    .detail-info {
        background: #f8fbfa;
        border: 1px solid #edf2f0;
        border-radius: 10px;
        padding: 13px 14px;
        margin-bottom: 11px;
    }

    .detail-label {
        display: block;
        color: #91a29d;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 5px;
    }

    .detail-value {
        color: #24483f;
        font-size: 12px;
        font-weight: 700;
        word-break: break-word;
    }

    .detail-stat {
        border: 1px solid #e7eeeb;
        border-radius: 12px;
        padding: 17px;
        height: 100%;
    }

    .detail-stat-number {
        font-size: 23px;
        color: #0b2f2c;
        font-weight: 800;
    }

    .detail-stat-label {
        font-size: 11px;
        color: #82948e;
        font-weight: 600;
    }

    .detail-table {
        min-width: 600px;
        margin-bottom: 0;
    }

    .detail-table thead th {
        background: #f8faf9;
        color: #82948e;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        padding: 13px 12px;
        white-space: nowrap;
        border-bottom: 1px solid #e7eeeb;
    }

    .detail-table tbody td {
        color: #526b64;
        font-size: 12px;
        padding: 15px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f3f2;
    }

    .detail-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-pending {
        background: #fff5d6;
        color: #9a6b00;
    }

    .status-confirmed {
        background: #e4f7ed;
        color: #16804a;
    }

    .status-cancelled {
        background: #ffeded;
        color: #c0392b;
    }

    .detail-empty {
        text-align: center;
        padding: 35px 15px !important;
        color: #91a29d !important;
    }

    .detail-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 15px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        transition: .2s;
        border: none;
    }

    .detail-btn-back {
        background: #e8f5f1;
        color: #0f766e;
    }

    .detail-btn-edit {
        background: #0f766e;
        color: white;
    }

    .detail-btn:hover {
        opacity: .85;
    }

    @media(max-width:575px) {
        .detail-welcome {
            padding: 23px 20px;
        }

        .detail-welcome h2 {
            font-size: 19px;
        }

        .detail-card {
            padding: 17px;
        }
    }
</style>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

@php
    $initials = collect(explode(' ', trim($participant->name)))
        ->filter()
        ->take(2)
        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
        ->implode('');
@endphp

{{-- Header --}}
<div class="detail-welcome">
    <h2>Detail Peserta</h2>
    <p>
        Informasi lengkap peserta dan riwayat pendaftaran kursus KursusKu.
    </p>
</div>

{{-- Tombol --}}
<div class="mb-4 d-flex flex-wrap gap-2">
    <a href="{{ route('admin.participants.index') }}"
        class="detail-btn detail-btn-back">
        &larr; Kembali ke Daftar Peserta
    </a>

    <a href="{{ route('admin.participants.edit', $participant->id) }}"
        class="detail-btn detail-btn-edit">
        ✎ Edit Data Peserta
    </a>
</div>

<div class="row g-4">

    {{-- Informasi Profil --}}
    <div class="col-lg-4">
        <div class="detail-card">

            <div class="detail-profile">
                @if($participant->photo)
                    <img src="{{ asset('storage/' . $participant->photo) }}"
                        alt="Foto {{ $participant->name }}"
                        class="detail-avatar">
                @else
                    <div class="detail-avatar">
                        {{ $initials ?: 'P' }}
                    </div>
                @endif

                <h3 class="detail-name">{{ $participant->name }}</h3>

                <div class="detail-email">{{ $participant->email }}</div>

                <span class="detail-badge">Peserta Terdaftar</span>
            </div>

            <hr>

            <h5 class="detail-card-title">Informasi Pribadi</h5>

            <div class="detail-info">
                <span class="detail-label">Nama Lengkap</span>
                <div class="detail-value">{{ $participant->name }}</div>
            </div>

            <div class="detail-info">
                <span class="detail-label">Alamat Email</span>
                <div class="detail-value">{{ $participant->email }}</div>
            </div>

            <div class="detail-info">
                <span class="detail-label">Nomor HP</span>
                <div class="detail-value">{{ $participant->phone ?: '-' }}</div>
            </div>

            <div class="detail-info mb-0">
                <span class="detail-label">Tanggal Bergabung</span>
                <div class="detail-value">
                    {{ $participant->created_at
                        ? $participant->created_at->format('d F Y')
                        : '-' }}
                </div>
            </div>

        </div>
    </div>

    {{-- Riwayat Kursus --}}
    <div class="col-lg-8">

        {{-- Statistik --}}
        <div class="row g-3 mb-4">

            <div class="col-6 col-md-3">
                <div class="detail-stat">
                    <div class="detail-stat-number">{{ $stats['total'] }}</div>
                    <div class="detail-stat-label">Total Kursus</div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="detail-stat">
                    <div class="detail-stat-number">{{ $stats['pending'] }}</div>
                    <div class="detail-stat-label">Menunggu</div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="detail-stat">
                    <div class="detail-stat-number">{{ $stats['confirmed'] }}</div>
                    <div class="detail-stat-label">Dikonfirmasi</div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="detail-stat">
                    <div class="detail-stat-number">{{ $stats['cancelled'] }}</div>
                    <div class="detail-stat-label">Dibatalkan</div>
                </div>
            </div>

        </div>

        {{-- Tabel Riwayat --}}
        <div class="detail-card">

            <h5 class="detail-card-title">
                Riwayat Pendaftaran Kursus
            </h5>

            <div class="table-responsive">
                <table class="table detail-table">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kursus</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($participant->enrollments as $index => $enrollment)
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
                                        <span class="detail-status status-pending">
                                            Menunggu
                                        </span>
                                    @elseif($enrollment->status === 'confirmed')
                                        <span class="detail-status status-confirmed">
                                            Dikonfirmasi
                                        </span>
                                    @else
                                        <span class="detail-status status-cancelled">
                                            Dibatalkan
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="detail-empty">
                                    <div class="fs-2 mb-2">📚</div>
                                    Peserta ini belum memiliki riwayat pendaftaran kursus.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

    </div>
</div>

@endsection
