
@extends('layouts.admin')

@section('title', 'Dashboard | KursusKu')
@section('page-heading', 'Dashboard Overview')

@section('content')

<style>
    .dash-page {
        color: #173e37;
    }

    /* WELCOME */
    .dash-welcome {
        position: relative;
        overflow: hidden;
        padding: 30px;
        margin-bottom: 24px;
        color: #fff;
        border-radius: 22px;
        background:
            radial-gradient(circle at 90% 15%, rgba(251,191,36,.18), transparent 27%),
            linear-gradient(120deg, #082521, #0b3b34 55%, #0f766e);
        box-shadow: 0 14px 35px rgba(8,37,33,.12);
    }

    .dash-welcome::after {
        content: "K";
        position: absolute;
        right: 35px;
        top: -55px;
        font-size: 220px;
        line-height: 1;
        font-weight: 900;
        color: rgba(255,255,255,.045);
        pointer-events: none;
    }

    .dash-welcome-content {
        position: relative;
        z-index: 1;
    }

    .dash-eyebrow {
        color: #fbbf24;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 10px;
    }

    .dash-welcome h2 {
        font-size: clamp(20px, 3vw, 27px);
        font-weight: 800;
        margin: 0 0 9px;
    }

    .dash-welcome p {
        color: rgba(255,255,255,.72);
        font-size: 12px;
        margin: 0;
        max-width: 520px;
        line-height: 1.8;
    }

    .dash-date {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
        padding: 8px 14px;
        border-radius: 30px;
        border: 1px solid rgba(255,255,255,.17);
        background: rgba(255,255,255,.09);
        color: #fff;
        font-size: 11px;
        font-weight: 600;
    }

    /* SECTION */
    .dash-section-label {
        color: #82948e;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.3px;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    /* STATISTICS */
    .dash-stat {
        height: 100%;
        min-height: 145px;
        padding: 19px;
        border: 1px solid #e8efec;
        border-radius: 17px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(11,47,44,.025);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .dash-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(11,47,44,.075);
    }

    .dash-stat-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 17px;
    }

    .dash-stat-label {
        color: #82948e;
        font-size: 11px;
        font-weight: 700;
    }

    .dash-stat-icon {
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        font-size: 19px;
    }

    .icon-teal {
        background: #e0f5ef;
        color: #0f766e;
    }

    .icon-gold {
        background: #fff5d9;
        color: #aa790b;
    }

    .icon-blue {
        background: #eaf0ff;
        color: #5275b5;
    }

    .icon-orange {
        background: #fff0e5;
        color: #c66b24;
    }

    .dash-stat-value {
        color: #0b2f2c;
        font-size: 29px;
        font-weight: 800;
        line-height: 1.15;
    }

    .dash-stat-note {
        color: #9aa9a4;
        font-size: 10px;
        margin-top: 8px;
    }

    /* PANEL */
    .dash-panel {
        height: 100%;
        padding: 22px;
        border: 1px solid #e8efec;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(11,47,44,.025);
    }

    .dash-panel-title {
        color: #123b34;
        font-size: 14px;
        font-weight: 800;
    }

    .dash-panel-subtitle {
        color: #98a7a2;
        font-size: 10px;
        margin-top: 5px;
    }

    .dash-period {
        display: inline-flex;
        align-items: center;
        padding: 7px 12px;
        border-radius: 20px;
        color: #0f766e;
        background: #e5f6f1;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    /* OLD MONTHLY CHART */
    .dash-chart {
        height: 220px;
        display: flex;
        align-items: end;
        justify-content: space-around;
        gap: 12px;
        padding: 20px 5px 0;
        margin-top: 15px;
        border-bottom: 1px solid #e8efec;
        background: repeating-linear-gradient(
            to bottom,
            transparent 0,
            transparent 49px,
            #edf2f0 50px
        );
    }

    .dash-chart-item {
        flex: 1;
        min-width: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: end;
    }

    .dash-chart-value {
        color: #52756c;
        font-size: 10px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .dash-chart-bar {
        width: min(36px, 75%);
        min-height: 5px;
        border-radius: 8px 8px 3px 3px;
        background: linear-gradient(180deg, #fbbf24, #0f766e);
        box-shadow: 0 4px 10px rgba(15,118,110,.12);
        transition: height .3s ease;
    }

    .dash-chart-label {
        color: #82948e;
        font-size: 10px;
        margin-top: 10px;
        white-space: nowrap;
    }

    /* STATUS */
    .dash-status-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 0;
        border-bottom: 1px solid #edf2f0;
    }

    .dash-status-row:last-child {
        border-bottom: 0;
    }

    .dash-status-name {
        display: flex;
        align-items: center;
        color: #61766f;
        font-size: 11px;
        font-weight: 600;
    }

    .dash-status-count {
        color: #123b34;
        font-size: 14px;
        font-weight: 800;
    }

    .dash-dot {
        width: 9px;
        height: 9px;
        flex-shrink: 0;
        border-radius: 50%;
        margin-right: 9px;
    }

    /* TABLE */
    .dash-table {
        min-width: 620px;
        margin: 0;
    }

    .dash-table thead th {
        padding: 14px 12px;
        color: #82948e;
        background: #f8faf9;
        border-bottom: 1px solid #e8efec;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
    }

    .dash-table tbody td {
        padding: 15px 12px;
        color: #61766f;
        font-size: 11px;
        vertical-align: middle;
        border-bottom: 1px solid #f0f3f2;
    }

    .dash-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .dash-participant {
        color: #173e37;
        font-size: 11px;
        font-weight: 800;
    }

    .dash-email {
        color: #9aa9a4;
        font-size: 10px;
        margin-top: 4px;
    }

    .dash-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 30px;
        font-size: 9px;
        font-weight: 800;
        white-space: nowrap;
    }

    .badge-confirmed {
        color: #15803d;
        background: #dcfce7;
    }

    .badge-pending {
        color: #a87908;
        background: #fff5d6;
    }

    .badge-cancelled {
        color: #64748b;
        background: #eef2f6;
    }

    .dash-link {
        color: #0f766e;
        font-size: 10px;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
    }

    .dash-link:hover {
        color: #a87908;
    }

    .dash-empty {
        padding: 35px 10px !important;
        color: #9aa9a4 !important;
        text-align: center;
    }

    /* ADVANCED ANALYTICS */
    .analytics-summary {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .analytics-mini-card {
        background: #fff;
        border: 1px solid #e8efec;
        border-radius: 16px;
        padding: 19px;
        box-shadow: 0 4px 15px rgba(11,47,44,.025);
    }

    .analytics-mini-label {
        color: #82948e;
        font-size: 11px;
        font-weight: 700;
    }

    .analytics-mini-value {
        color: #0b2f2c;
        font-size: 25px;
        font-weight: 800;
        margin-top: 8px;
    }

    .analytics-filter {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .analytics-filter select {
        border: 1px solid #dce8e3;
        border-radius: 9px;
        padding: 9px 12px;
        color: #173e37;
        background: #fff;
        font-size: 11px;
        font-weight: 700;
        outline: none;
    }

    .analytics-filter button {
        border: 0;
        border-radius: 9px;
        padding: 10px 15px;
        background: #0f766e;
        color: #fff;
        font-size: 11px;
        font-weight: 800;
        transition: .2s ease;
    }

    .analytics-filter button:hover {
        background: #0b2f2c;
    }

    .analytics-chart-container {
        position: relative;
        width: 100%;
        height: 280px;
        margin-top: 20px;
    }

    .analytics-chart-container.doughnut {
        height: 245px;
    }

    .analytics-chart-container.horizontal {
        height: 260px;
    }

    .analytics-empty {
        color: #98a7a2;
        font-size: 11px;
        text-align: center;
        padding: 20px;
    }

    /* RESPONSIVE */
    @media (max-width: 575px) {
        .dash-welcome {
            padding: 23px 20px;
            border-radius: 17px;
        }

        .dash-welcome::after {
            right: 0;
            font-size: 160px;
        }

        .dash-stat {
            min-height: 135px;
            padding: 15px;
        }

        .dash-stat-value {
            font-size: 24px;
        }

        .dash-stat-icon {
            width: 36px;
            height: 36px;
            font-size: 16px;
        }

        .dash-panel {
            padding: 17px;
        }

        .dash-chart {
            gap: 5px;
        }

        .dash-chart-label {
            font-size: 8px;
        }

        .analytics-summary {
            gap: 9px;
        }

        .analytics-mini-card {
            padding: 14px;
        }

        .analytics-mini-value {
            font-size: 21px;
        }

        .analytics-filter {
            width: 100%;
            margin-top: 15px;
        }

        .analytics-filter select {
            flex: 1;
            min-width: 0;
        }

        .analytics-chart-container {
            height: 230px;
        }

        .analytics-chart-container.doughnut {
            height: 220px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .dash-stat,
        .dash-chart-bar {
            transition: none;
        }
    }
</style>

<div class="dash-page">

    {{-- ==========================================
         SAMBUTAN
    ========================================== --}}

    <div class="dash-welcome">
        <div class="dash-welcome-content">

            <div class="dash-eyebrow">
                KursusKu Administration
            </div>

            <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>

            <p>
                Pantau dan kelola aktivitas KursusKu melalui satu
                halaman administrasi yang terintegrasi.
            </p>

            <span class="dash-date">
                &#128197;
                {{ now()->translatedFormat('l, d F Y') }}
            </span>

        </div>
    </div>

    {{-- ==========================================
         STATISTIK UTAMA
    ========================================== --}}

    <div class="dash-section-label">Ringkasan Sistem</div>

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

                <div class="dash-stat-note">
                    Seluruh kursus terdaftar
                </div>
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

                <div class="dash-stat-note">
                    Peserta dalam sistem
                </div>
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

                <div class="dash-stat-note">
                    Seluruh transaksi pendaftaran
                </div>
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

                <div class="dash-stat-note">
                    Pendaftaran berstatus pending
                </div>
            </div>
        </div>

    </div>

    {{-- ==========================================
         GRAFIK LAMA DAN STATUS KURSUS
    ========================================== --}}

    <div class="dash-section-label">Analisis Aktivitas</div>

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

                    <span class="dash-period">6 Bulan</span>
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

                <div class="dash-panel-title">
                    Status Kursus
                </div>

                <div class="dash-panel-subtitle">
                    Ringkasan kondisi seluruh kursus
                </div>

                <div class="mt-3">

                    <div class="dash-status-row">
                        <span class="dash-status-name">
                            <span class="dash-dot" style="background:#14b8a6;"></span>
                            Pendaftaran Dibuka
                        </span>

                        <span class="dash-status-count">
                            {{ $courseStats['open'] }}
                        </span>
                    </div>

                    <div class="dash-status-row">
                        <span class="dash-status-name">
                            <span class="dash-dot" style="background:#fbbf24;"></span>
                            Draft
                        </span>

                        <span class="dash-status-count">
                            {{ $courseStats['draft'] }}
                        </span>
                    </div>

                    <div class="dash-status-row">
                        <span class="dash-status-name">
                            <span class="dash-dot" style="background:#94a3b8;"></span>
                            Ditutup
                        </span>

                        <span class="dash-status-count">
                            {{ $courseStats['closed'] }}
                        </span>
                    </div>

                    <div class="dash-status-row">
                        <span class="dash-status-name">
                            <span class="dash-dot" style="background:#0b2f2c;"></span>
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

    {{-- ==========================================
         ADVANCED ANALYTICS
    ========================================== --}}

    <div class="dash-section-label">
        Advanced Analytics
    </div>

    {{-- Filter periode --}}
    <div class="dash-panel mb-3">

        <div class="d-flex justify-content-between align-items-start flex-wrap">

            <div>
                <div class="dash-panel-title">
                    Analisis Performa KursusKu
                </div>

                <div class="dash-panel-subtitle">
                    Pantau perkembangan dan performa pendaftaran.
                </div>
            </div>

            <form action="{{ url()->current() }}"
                method="GET"
                class="analytics-filter">

                <select name="period">
                    @foreach ($periodOptions as $key => $label)
                        <option value="{{ $key }}"
                            {{ $period === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>

                <button type="submit">
                    Terapkan
                </button>

            </form>

        </div>

    </div>

    {{-- Ringkasan analitik --}}
    <div class="analytics-summary">

        <div class="analytics-mini-card">
            <div class="analytics-mini-label">
                Total Pendaftaran Periode Ini
            </div>

            <div class="analytics-mini-value">
                {{ number_format($analyticsSummary['total']) }}
            </div>

            <div class="dash-stat-note">
                Seluruh status pendaftaran
            </div>
        </div>

        <div class="analytics-mini-card">
            <div class="analytics-mini-label">
                Tingkat Konfirmasi
            </div>

            <div class="analytics-mini-value">
                {{ number_format($analyticsSummary['confirmation_rate'], 1) }}%
            </div>

            <div class="dash-stat-note">
                {{ number_format($analyticsSummary['confirmed']) }}
                pendaftaran terkonfirmasi
            </div>
        </div>

    </div>

    {{-- Grafik tren dan distribusi status --}}
    <div class="row g-3 mb-3">

        <div class="col-lg-8">
            <div class="dash-panel">

                <div class="dash-panel-title">
                    Tren Pendaftaran
                </div>

                <div class="dash-panel-subtitle">
                    Perkembangan jumlah pendaftaran berdasarkan periode
                </div>

                <div class="analytics-chart-container">
                    <canvas id="enrollmentTrendChart"></canvas>
                </div>

            </div>
        </div>

        <div class="col-lg-4">
            <div class="dash-panel">

                <div class="dash-panel-title">
                    Distribusi Status
                </div>

                <div class="dash-panel-subtitle">
                    Perbandingan status pendaftaran
                </div>

                <div class="analytics-chart-container doughnut">
                    <canvas id="enrollmentStatusChart"></canvas>
                </div>

                <div class="mt-3">

                    @foreach ($statusDistribution as $item)

                        <div class="dash-status-row">

                            <span class="dash-status-name">
                                {{ $item['label'] }}
                            </span>

                            <span class="dash-status-count">
                                {{ number_format($item['total']) }}
                            </span>

                        </div>

                    @endforeach

                </div>

            </div>
        </div>

    </div>

    {{-- Performa kursus --}}
    <div class="dash-panel mb-4">

        <div class="dash-panel-title">
            Top 5 Performa Kursus
        </div>

        <div class="dash-panel-subtitle">
            Kursus berdasarkan jumlah pendaftaran pada periode terpilih
        </div>

        @if ($topCourses->isNotEmpty())

            <div class="analytics-chart-container horizontal">
                <canvas id="topCoursesChart"></canvas>
            </div>

        @else

            <div class="analytics-empty">
                Belum ada data pendaftaran pada periode ini.
            </div>

        @endif

    </div>

    {{-- ==========================================
         PENDAFTARAN TERBARU
    ========================================== --}}

    <div class="dash-section-label">Aktivitas Terbaru</div>

    <div class="dash-panel">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <div class="dash-panel-title">
                    Pendaftaran Terbaru
                </div>

                <div class="dash-panel-subtitle">
                    Lima aktivitas pendaftaran terakhir
                </div>
            </div>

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

                                @elseif ($enrollment->status === 'cancelled')

                                    <span class="dash-badge badge-cancelled">
                                        Dibatalkan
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

</div>

@endsection


{{-- ==========================================
     CHART.JS DAN GRAFIK ANALITIK
========================================== --}}

@push('admin-scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof Chart === 'undefined') {
        console.error('Chart.js gagal dimuat.');
        return;
    }

    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.color = '#82948e';

    // =====================================
    // 1. GRAFIK TREN PENDAFTARAN
    // =====================================

    const trendCanvas = document.getElementById('enrollmentTrendChart');

    if (trendCanvas) {

        const trendLabels = @json($analyticsTrend->pluck('label')->values());
        const trendValues = @json($analyticsTrend->pluck('total')->values());

        const ctx = trendCanvas.getContext('2d');

        const gradient = ctx.createLinearGradient(0, 0, 0, 280);
        gradient.addColorStop(0, 'rgba(15, 118, 110, 0.25)');
        gradient.addColorStop(1, 'rgba(15, 118, 110, 0.01)');

        new Chart(trendCanvas, {
            type: 'line',

            data: {
                labels: trendLabels,

                datasets: [{
                    label: 'Pendaftaran',
                    data: trendValues,

                    borderColor: '#0f766e',
                    backgroundColor: gradient,

                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,

                    pointRadius: 4,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#fbbf24',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#0b2f2c',
                        padding: 12,
                        displayColors: false
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#edf2f0'
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // =====================================
    // 2. GRAFIK DONAT STATUS PENDAFTARAN
    // =====================================

    const statusCanvas = document.getElementById('enrollmentStatusChart');

    if (statusCanvas) {

        const statusLabels = @json($statusDistribution->pluck('label')->values());
        const statusValues = @json($statusDistribution->pluck('total')->values());

        new Chart(statusCanvas, {
            type: 'doughnut',

            data: {
                labels: statusLabels,

                datasets: [{
                    data: statusValues,

                    backgroundColor: [
                        '#fbbf24',
                        '#0f766e',
                        '#94a3b8'
                    ],

                    borderWidth: 3,
                    borderColor: '#ffffff',
                    hoverOffset: 8
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                cutout: '72%',

                plugins: {
                    legend: {
                        position: 'bottom',

                        labels: {
                            usePointStyle: true,
                            pointStyle: 'circle',
                            padding: 15,
                            font: {
                                size: 10,
                                weight: '600'
                            }
                        }
                    }
                }
            }
        });
    }

    // =====================================
    // 3. GRAFIK PERFORMA KURSUS
    // =====================================

    const coursesCanvas = document.getElementById('topCoursesChart');

    if (coursesCanvas) {

        const courseLabels = @json($topCourses->pluck('name')->values());
        const courseValues = @json($topCourses->pluck('total')->values());

        new Chart(coursesCanvas, {
            type: 'bar',

            data: {
                labels: courseLabels,

                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: courseValues,

                    backgroundColor: [
                        '#0f766e',
                        '#168b80',
                        '#38a69b',
                        '#fbbf24',
                        '#d6a52a'
                    ],

                    borderRadius: 7,
                    maxBarThickness: 35
                }]
            },

            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        backgroundColor: '#0b2f2c',
                        padding: 12
                    }
                },

                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        },
                        grid: {
                            color: '#edf2f0'
                        }
                    },

                    y: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

});
</script>

@endpush
