@extends('layouts.admin')

@section('title', 'Dashboard Admin | KursusKu')
@section('page-heading', 'Dashboard Overview')

@section('content')

<style>
    .dash-welcome {
        background: linear-gradient(120deg, #0b2f2c, #0f766e);
        border-radius: 18px;
        padding: 28px 32px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 26px;
    }

    .dash-welcome::after {
        content: "K";
        position: absolute;
        right: 35px;
        top: -42px;
        font-size: 190px;
        font-weight: 800;
        color: rgba(255,255,255,.06);
        line-height: 1;
    }

    .dash-welcome h2 {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .dash-welcome p {
        color: rgba(255,255,255,.75);
        font-size: 13px;
        margin: 0;
    }

    .dash-date {
        display: inline-block;
        margin-top: 17px;
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 30px;
        padding: 7px 13px;
        font-size: 11px;
        color: #fff;
    }

    .dash-stat {
        height: 100%;
        background: white;
        border: 1px solid #e7eeeb;
        border-radius: 15px;
        padding: 20px;
        transition: .2s ease;
    }

    .dash-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(11,47,44,.07);
    }

    .dash-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 17px;
    }

    .dash-stat-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        font-size: 19px;
    }

    .icon-teal { background: #ccfbf1; color: #0f766e; }
    .icon-gold { background: #fff5d6; color: #a87908; }
    .icon-blue { background: #e8f0ff; color: #4169a8; }
    .icon-orange { background: #fff0e4; color: #c66b24; }

    .dash-stat-label {
        color: #718580;
        font-size: 12px;
        font-weight: 600;
    }

    .dash-stat-value {
        color: #0b2f2c;
        font-size: 27px;
        font-weight: 800;
        line-height: 1.2;
    }

    .dash-stat-note {
        color: #91a29d;
        font-size: 10px;
        margin-top: 7px;
    }

    .dash-panel {
        background: white;
        border: 1px solid #e7eeeb;
        border-radius: 15px;
        padding: 22px;
        height: 100%;
    }

    .dash-panel-title {
        color: #0b2f2c;
        font-size: 15px;
        font-weight: 800;
        margin-bottom: 4px;
    }

    .dash-panel-subtitle {
        color: #8a9b96;
        font-size: 11px;
    }

    .dash-chart {
        height: 210px;
        display: flex;
        align-items: end;
        justify-content: space-around;
        gap: 12px;
        padding: 18px 4px 0;
        border-bottom: 1px solid #e7eeeb;
        background: repeating-linear-gradient(
            to bottom,
            transparent 0,
            transparent 49px,
            #edf2f0 50px
        );
    }

    .dash-chart-item {
        flex: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: end;
        align-items: center;
        min-width: 0;
    }

    .dash-chart-value {
        color: #54736c;
        font-size: 10px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .dash-chart-bar {
        width: min(34px, 75%);
        min-height: 5px;
        border-radius: 7px 7px 2px 2px;
        background: linear-gradient(180deg, #14b8a6, #0f766e);
        transition: height .3s ease;
    }

    .dash-chart-label {
        color: #82948e;
        font-size: 10px;
        margin-top: 9px;
        white-space: nowrap;
    }

    .dash-status-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0;
        border-bottom: 1px solid #edf2f0;
    }

    .dash-status-row:last-child {
        border-bottom: 0;
    }

    .dash-status-name {
        color: #526b64;
        font-size: 12px;
        font-weight: 600;
    }

    .dash-status-count {
        color: #0b2f2c;
        font-size: 14px;
        font-weight: 800;
    }

    .dash-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
        margin-right: 8px;
    }

    .dash-table {
        min-width: 620px;
        margin: 0;
    }

    .dash-table thead th {
        color: #82948e;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .6px;
        padding: 13px 12px;
        background: #f8faf9;
        border-bottom: 1px solid #e7eeeb;
    }

    .dash-table tbody td {
        color: #526b64;
        font-size: 11px;
        padding: 15px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f3f2;
    }

    .dash-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .dash-participant {
        color: #173e37;
        font-weight: 700;
        font-size: 11px;
    }

    .dash-email {
        color: #93a29e;
        font-size: 10px;
        margin-top: 3px;
    }

    .dash-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 9px;
        font-weight: 800;
    }

    .badge-confirmed {
        background: #dcfce7;
        color: #15803d;
    }

    .badge-pending {
        background: #fff5d6;
        color: #a87908;
    }

    .dash-link {
        color: #0f766e;
        font-size: 11px;
        font-weight: 700;
        text-decoration: none;
    }

    .dash-link:hover {
        color: #0b2f2c;
    }

    .dash-empty {
        text-align: center;
        padding: 30px 10px !important;
        color: #93a29e !important;
    }

    @media (max-width: 575px) {
        .dash-welcome { padding: 23px 20px; }
        .dash-welcome h2 { font-size: 19px; }
        .dash-welcome::after { right: 5px; }
        .dash-stat { padding: 16px; }
        .dash-stat-value { font-size: 23px; }
        .dash-panel { padding: 17px; }
        .dash-chart { gap: 5px; }
        .dash-chart-label { font-size: 9px; }
    }
</style>

{{-- Sambutan --}}
<div class="dash-welcome">
    <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>

    <p>
        Kelola aktivitas KursusKu dengan lebih mudah melalui
        halaman administrasi ini.
    </p>

    <span class="dash-date">
        &#128197; {{ now()->translatedFormat('l, d F Y') }}
    </span>
</div>

{{-- Statistik utama --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-xl-3">
        <div class="dash-stat">
            <div class="dash-stat-top">
                <span class="dash-stat-label">Total Kursus</span>
                <div class="dash-stat-icon icon-teal">&#128218;</div>
            </div>

            <div class="dash-stat-value">
                {{ number_format($stats['total_courses']) }}
            </div>

            <div class="dash-stat-note">Seluruh kursus terdaftar</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="dash-stat">
            <div class="dash-stat-top">
                <span class="dash-stat-label">Total Peserta</span>
                <div class="dash-stat-icon icon-gold">&#128100;</div>
            </div>

            <div class="dash-stat-value">
                {{ number_format($stats['total_participants']) }}
            </div>

            <div class="dash-stat-note">Peserta dalam sistem</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="dash-stat">
            <div class="dash-stat-top">
                <span class="dash-stat-label">Total Pendaftaran</span>
                <div class="dash-stat-icon icon-blue">&#128221;</div>
            </div>

            <div class="dash-stat-value">
                {{ number_format($stats['total_enrollments']) }}
            </div>

            <div class="dash-stat-note">Seluruh transaksi pendaftaran</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="dash-stat">
            <div class="dash-stat-top">
                <span class="dash-stat-label">Menunggu Konfirmasi</span>
                <div class="dash-stat-icon icon-orange">&#9203;</div>
            </div>

            <div class="dash-stat-value">
                {{ number_format($stats['pending_enrollments']) }}
            </div>

            <div class="dash-stat-note">Pendaftaran berstatus pending</div>
        </div>
    </div>

</div>

{{-- Grafik dan status kursus --}}
<div class="row g-3 mb-4">

    <div class="col-lg-8">
        <div class="dash-panel">

            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="dash-panel-title">
                        Statistik Pendaftaran
                    </div>

                    <div class="dash-panel-subtitle">
                        Aktivitas pendaftaran selama enam bulan terakhir
                    </div>
                </div>

                <span class="badge rounded-pill"
                    style="background:#ccfbf1;color:#0f766e;font-size:10px;">
                    6 Bulan
                </span>
            </div>

            @php
                $maxMonthly = max(
                    1,
                    $monthlyRegistrations->max('total') ?? 0
                );
            @endphp

            <div class="dash-chart">

                @foreach ($monthlyRegistrations as $item)

                    @php
                        $barHeight = $item['total'] > 0
                            ? max(8, ($item['total'] / $maxMonthly) * 145)
                            : 5;
                    @endphp

                    <div class="dash-chart-item">

                        <div class="dash-chart-value">
                            {{ $item['total'] }}
                        </div>

                        <div class="dash-chart-bar"
                            style="height: {{ $barHeight }}px;">
                        </div>

                        <div class="dash-chart-label">
                            {{ $item['month'] }}
                        </div>

                    </div>

                @endforeach

            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="dash-panel">

            <div class="dash-panel-title">Status Kursus</div>

            <div class="dash-panel-subtitle">
                Ringkasan kondisi seluruh kursus
            </div>

            <div class="mt-3">

                <div class="dash-status-row">
                    <span class="dash-status-name">
                        <span class="dash-dot"
                            style="background:#14b8a6;"></span>
                        Pendaftaran Dibuka
                    </span>

                    <span class="dash-status-count">
                        {{ $courseStats['open'] }}
                    </span>
                </div>

                <div class="dash-status-row">
                    <span class="dash-status-name">
                        <span class="dash-dot"
                            style="background:#fbbf24;"></span>
                        Draft
                    </span>

                    <span class="dash-status-count">
                        {{ $courseStats['draft'] }}
                    </span>
                </div>

                <div class="dash-status-row">
                    <span class="dash-status-name">
                        <span class="dash-dot"
                            style="background:#94a3b8;"></span>
                        Ditutup
                    </span>

                    <span class="dash-status-count">
                        {{ $courseStats['closed'] }}
                    </span>
                </div>

                <div class="dash-status-row">
                    <span class="dash-status-name">
                        <span class="dash-dot"
                            style="background:#0b2f2c;"></span>
                        Administrator
                    </span>

                    <span class="dash-status-count">
                        {{ $stats['total_admins'] }}
                    </span>
                </div>

            </div>
        </div>
    </div>

</div>

{{-- Pendaftaran terbaru --}}
<div class="dash-panel">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>
            <div class="dash-panel-title">Pendaftaran Terbaru</div>

            <div class="dash-panel-subtitle">
                Lima aktivitas pendaftaran terakhir
            </div>
        </div>

        {{-- Route diperbaiki: menuju halaman pendaftaran admin --}}
        <a href="{{ route('admin.enrollments.index') }}"
           class="dash-link">
            Lihat Semua &rarr;
        </a>

    </div>

    <div class="table-responsive">

        <table class="table dash-table">

            <thead>
                <tr>
                    <th>Peserta</th>
                    <th>Kursus</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($latestEnrollments as $enrollment)

                    <tr>

                        <td>
                            <div class="dash-participant">
                                {{ $enrollment->participant }}
                            </div>

                            <div class="dash-email">
                                {{ $enrollment->email }}
                            </div>
                        </td>

                        <td>
                            {{ $enrollment->course }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($enrollment->enrolled_at)->format('d M Y') }}
                        </td>

                        <td>

                            @if ($enrollment->status === 'confirmed')

                                <span class="dash-badge badge-confirmed">
                                    Terkonfirmasi
                                </span>

                            @else

                                <span class="dash-badge badge-pending">
                                    Menunggu
                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="dash-empty">
                            Belum ada data pendaftaran.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
</div>

@endsection
