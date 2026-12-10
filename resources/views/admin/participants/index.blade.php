
@extends('layouts.admin')

@section('title', 'Manajemen Peserta | KursusKu')
@section('page-heading', 'Manajemen Peserta')

@section('content')

<style>
    .participant-welcome {
        background: linear-gradient(120deg, #0b2f2c, #0f766e);
        color: white;
        border-radius: 18px;
        padding: 27px 30px;
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
    }

    .participant-welcome::after {
        content: "P";
        position: absolute;
        right: 30px;
        top: -45px;
        font-size: 190px;
        font-weight: 800;
        color: rgba(255,255,255,.06);
        pointer-events: none;
    }

    .participant-welcome h2 {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 8px;
    }

    .participant-welcome p {
        font-size: 13px;
        color: rgba(255,255,255,.75);
        margin: 0;
    }

    .participant-dashboard-btn,
    .participant-add-btn {
        display: inline-block;
        padding: 11px 17px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 11px;
        font-weight: 800;
        white-space: nowrap;
        transition: .2s;
        position: relative;
        z-index: 1;
    }

    .participant-dashboard-btn {
        background: #fbbf24;
        color: #173e37;
    }

    .participant-add-btn {
        background: white;
        color: #0f766e;
    }

    .participant-dashboard-btn:hover,
    .participant-add-btn:hover {
        transform: translateY(-2px);
    }

    .participant-stat {
        background: white;
        border: 1px solid #e7eeeb;
        border-radius: 15px;
        padding: 20px;
        height: 100%;
    }

    .participant-stat-label {
        color: #718580;
        font-size: 12px;
        font-weight: 600;
    }

    .participant-stat-value {
        color: #0b2f2c;
        font-size: 27px;
        font-weight: 800;
        margin-top: 8px;
    }

    .participant-stat-icon {
        width: 40px;
        height: 40px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        font-size: 19px;
    }

    .participant-panel {
        background: white;
        border: 1px solid #e7eeeb;
        border-radius: 16px;
        padding: 22px;
    }

    .participant-panel-title {
        color: #0b2f2c;
        font-size: 16px;
        font-weight: 800;
    }

    .participant-panel-subtitle {
        color: #91a29d;
        font-size: 11px;
        margin-top: 4px;
    }

    .participant-search {
        max-width: 360px;
        border: 1px solid #dbe8e4;
        border-radius: 10px;
        padding: 10px 13px;
        font-size: 12px;
    }

    .participant-search:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(15,118,110,.10);
        outline: none;
    }

    .participant-table {
        min-width: 1050px;
        margin-bottom: 0;
    }

    .participant-table thead th {
        background: #f8faf9;
        color: #82948e;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .5px;
        padding: 14px 12px;
        border-bottom: 1px solid #e7eeeb;
        white-space: nowrap;
    }

    .participant-table tbody td {
        padding: 15px 12px;
        font-size: 12px;
        color: #526b64;
        vertical-align: middle;
        border-bottom: 1px solid #f0f3f2;
    }

    .participant-table tbody tr:last-child td {
        border-bottom: none;
    }

    .participant-avatar {
        width: 43px;
        height: 43px;
        border-radius: 12px;
        background: #ccfbf1;
        color: #0f766e;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: 800;
        flex-shrink: 0;
        object-fit: cover;
    }

    .participant-name {
        color: #173e37;
        font-weight: 700;
        font-size: 12px;
    }

    .participant-email {
        color: #93a29e;
        font-size: 10px;
        margin-top: 3px;
    }

    .participant-count {
        background: #f0fdfa;
        color: #0f766e;
        border-radius: 20px;
        padding: 5px 10px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .participant-action {
        display: inline-block;
        padding: 7px 10px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 10px;
        font-weight: 800;
        border: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .participant-detail-btn {
        background: #ccfbf1;
        color: #0f766e;
    }

    .participant-edit-btn {
        background: #fff5d6;
        color: #9a6b00;
    }

    .participant-delete-btn {
        background: #ffeded;
        color: #c0392b;
    }

    .participant-action:hover {
        opacity: .8;
    }

    .participant-empty {
        text-align: center;
        padding: 35px 10px !important;
        color: #93a29e !important;
    }

    .participant-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .participant-pagination p {
        color: #82948e;
        font-size: 11px;
    }

    @media(max-width:575px) {
        .participant-welcome {
            padding: 23px 20px;
        }

        .participant-welcome h2 {
            font-size: 19px;
        }

        .participant-panel,
        .participant-stat {
            padding: 16px;
        }

        .participant-stat-value {
            font-size: 23px;
        }

        .participant-search {
            max-width: 100%;
            width: 100%;
        }
    }
</style>

{{-- Notifikasi --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Header --}}
<div class="participant-welcome">
    <div class="d-flex flex-column flex-md-row
        justify-content-between align-items-md-center gap-3">

        <div>
            <h2>Manajemen Peserta</h2>
            <p>
                Kelola dan pantau seluruh data peserta yang terdaftar
                dalam sistem KursusKu.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ auth()->user()->role === 'admin'
                ? route('admin.dashboard')
                : route('operator.dashboard') }}"
                class="participant-dashboard-btn">
                &larr; Dashboard
            </a>

            <a href="{{ route('admin.participants.create') }}"
                class="participant-add-btn">
                + Tambah Peserta
            </a>
        </div>
    </div>
</div>

{{-- Statistik --}}
<div class="row g-3 mb-4">

    <div class="col-12 col-md-4">
        <div class="participant-stat">
            <div class="d-flex justify-content-between align-items-center">
                <span class="participant-stat-label">Total Peserta</span>
                <div class="participant-stat-icon"
                    style="background:#ccfbf1;color:#0f766e;">👥</div>
            </div>
            <div class="participant-stat-value">
                {{ number_format($stats['total']) }}
            </div>
            <small class="text-muted">Seluruh peserta terdaftar</small>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="participant-stat">
            <div class="d-flex justify-content-between align-items-center">
                <span class="participant-stat-label">Sudah Mengikuti Kursus</span>
                <div class="participant-stat-icon"
                    style="background:#fff5d6;color:#a87908;">✓</div>
            </div>
            <div class="participant-stat-value">
                {{ number_format($stats['with_enrollments']) }}
            </div>
            <small class="text-muted">Memiliki riwayat pendaftaran</small>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="participant-stat">
            <div class="d-flex justify-content-between align-items-center">
                <span class="participant-stat-label">Belum Mengikuti Kursus</span>
                <div class="participant-stat-icon"
                    style="background:#e8f0ff;color:#4169a8;">○</div>
            </div>
            <div class="participant-stat-value">
                {{ number_format($stats['without_enrollments']) }}
            </div>
            <small class="text-muted">Belum memiliki pendaftaran</small>
        </div>
    </div>

</div>

{{-- Tabel peserta --}}
<div class="participant-panel">

    <div class="d-flex flex-column flex-md-row
        justify-content-between align-items-md-center gap-3 mb-4">

        <div>
            <div class="participant-panel-title">Daftar Seluruh Peserta</div>
            <div class="participant-panel-subtitle">
                Informasi peserta yang tersimpan dalam database
            </div>
        </div>

        <form action="{{ route('admin.participants.index') }}"
            method="GET" class="d-flex flex-wrap gap-2">

            <input type="text"
                name="search"
                class="form-control participant-search"
                placeholder="Cari nama, email, atau HP..."
                value="{{ $search }}">

            <button type="submit" class="btn"
                style="background:#0f766e;color:white;
                border-radius:10px;font-size:12px;padding:9px 15px;">
                Cari
            </button>

            @if($search)
                <a href="{{ route('admin.participants.index') }}"
                    class="btn btn-light"
                    style="border-radius:10px;font-size:12px;">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table participant-table">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama Peserta</th>
                    <th>Nomor HP</th>
                    <th>Total Kursus</th>
                    <th>Tanggal Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($participants as $participant)
                    <tr>
                        <td>
                            @if($participant->photo)
                                <img src="{{ asset('storage/' . $participant->photo) }}"
                                    alt="Foto {{ $participant->name }}"
                                    class="participant-avatar">
                            @else
                                <div class="participant-avatar">
                                    {{ strtoupper(substr($participant->name, 0, 1)) }}
                                </div>
                            @endif
                        </td>

                        <td>
                            <div class="participant-name">
                                {{ $participant->name }}
                            </div>
                            <div class="participant-email">
                                {{ $participant->email }}
                            </div>
                        </td>

                        <td>{{ $participant->phone ?: '-' }}</td>

                        <td>
                            <span class="participant-count">
                                {{ $participant->enrollments_count }} Kursus
                            </span>
                        </td>

                        <td>
                            {{ $participant->created_at
                                ? $participant->created_at->format('d M Y')
                                : '-' }}
                        </td>

                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('admin.participants.show', $participant->id) }}"
                                    class="participant-action participant-detail-btn">
                                    Detail
                                </a>

                                <a href="{{ route('admin.participants.edit', $participant->id) }}"
                                    class="participant-action participant-edit-btn">
                                    Edit
                                </a>

                                @if($participant->enrollments_count == 0)
                                    <form action="{{ route('admin.participants.destroy', $participant->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus peserta {{ addslashes($participant->name) }}? Data yang dihapus tidak dapat dikembalikan.')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="participant-action participant-delete-btn">
                                            Hapus
                                        </button>
                                    </form>
                                @else
                                    <span class="participant-action"
                                        style="background:#f1f5f4;color:#82948e;"
                                        title="Peserta masih memiliki riwayat enrollment">
                                        Terkunci
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="participant-empty">
                            @if($search)
                                Peserta dengan kata kunci tersebut tidak ditemukan.
                            @else
                                Belum ada data peserta yang terdaftar.
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="participant-pagination mt-4">
        <div class="d-flex flex-column flex-md-row
            justify-content-between align-items-center gap-3">

            <p class="mb-0">
                Menampilkan {{ $participants->firstItem() ?? 0 }}
                sampai {{ $participants->lastItem() ?? 0 }}
                dari {{ $participants->total() }} peserta
            </p>

            {{ $participants->links() }}
        </div>
    </div>

</div>

@endsection
