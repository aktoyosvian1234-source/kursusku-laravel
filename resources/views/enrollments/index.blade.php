
@extends('layouts.admin')

@section('title', 'Data Pendaftaran | KursusKu')
@section('page-heading', 'Data Pendaftaran')

@section('content')

<style>
    .enrollment-page {
        padding: 10px 0 30px;
    }

    .enrollment-header {
        background: linear-gradient(120deg, #10302c, #176b60);
        color: white;
        padding: 25px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .enrollment-header h3 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .enrollment-header p {
        margin-bottom: 0;
        color: rgba(255,255,255,.8);
    }

    .enrollment-card {
        background: white;
        border: 1px solid #e5ece9;
        border-radius: 15px;
        padding: 22px;
        box-shadow: 0 5px 18px rgba(0,0,0,.04);
    }

    .enrollment-table th {
        background: #f2f7f5;
        color: #24443d;
        font-size: 13px;
        white-space: nowrap;
    }

    .enrollment-table td {
        font-size: 14px;
        vertical-align: middle;
    }

    .enrollment-total {
        color: #64748b;
        font-size: 14px;
        margin-top: 18px;
    }

    .enrollment-empty {
        padding: 35px 15px !important;
        color: #64748b;
    }

    .enrollment-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .enrollment-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #fbbf24;
        color: #173b35;
        padding: 10px 16px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
        border: none;
        transition: .2s;
    }

    .enrollment-action-btn:hover {
        background: #fcd34d;
        color: #173b35;
        transform: translateY(-2px);
    }

    .enrollment-alert-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #166534;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 20px;
    }

    .enrollment-alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 20px;
    }

    .enrollment-row-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 7px;
    }

    .enrollment-row-actions form {
        margin: 0;
    }

    .enrollment-btn-edit,
    .enrollment-btn-delete {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 7px 12px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        border: none;
        transition: .2s;
    }

    .enrollment-btn-edit {
        background: #fbbf24;
        color: #173b35;
    }

    .enrollment-btn-edit:hover {
        background: #f59e0b;
        color: #173b35;
    }

    .enrollment-btn-delete {
        background: #dc3545;
        color: white;
    }

    .enrollment-btn-delete:hover {
        background: #bb2d3b;
        color: white;
    }

    @media (max-width: 520px) {
        .enrollment-header {
            padding: 20px;
        }

        .enrollment-card {
            padding: 15px;
        }

        .enrollment-actions {
            width: 100%;
            flex-direction: column;
            align-items: stretch;
        }

        .enrollment-action-btn {
            width: 100%;
        }
    }
</style>

<div class="enrollment-page">

    <div class="enrollment-header">
        <h3>Data Pendaftaran Kursus</h3>
        <p>
            Kelola dan pantau seluruh peserta yang telah mendaftar
            pada kursus di KursusKu.
        </p>
    </div>

    <div class="enrollment-card">

        {{-- Notifikasi berhasil --}}
        @if (session('success'))
            <div class="enrollment-alert-success">
                <strong>Berhasil!</strong>
                {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi kesalahan --}}
        @if ($errors->any())
            <div class="enrollment-alert-error">
                <strong>Terjadi kesalahan!</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

            <div>
                <h5 class="fw-bold mb-1">Daftar Pendaftaran</h5>
                <p class="text-muted small mb-0">
                    Informasi peserta dan kursus yang dipilih.
                </p>
            </div>

            <div class="enrollment-actions">

                {{-- Tombol tambah enrollment --}}
                <a href="{{ route('admin.enrollments.create') }}"
                   class="enrollment-action-btn">
                    + Tambah Enrollment
                </a>

                {{-- Tombol kembali ke dashboard --}}
                <a href="{{ auth()->user()->role === 'admin'
                    ? route('admin.dashboard')
                    : route('operator.dashboard') }}"
                   class="enrollment-action-btn">
                    &larr; Kembali ke Dashboard
                </a>

            </div>

        </div>

        <div class="table-responsive">

            <table class="table table-bordered table-hover enrollment-table align-middle">

                <thead>
                    <tr>
                        <th width="55">No</th>
                        <th>Nama Peserta</th>
                        <th>Email</th>
                        <th>Nomor Telepon</th>
                        <th>Kursus</th>
                        <th>Tanggal Mulai</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($enrollments as $enrollment)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $enrollment->participant->name ?? '-' }}
                            </td>

                            <td>
                                {{ $enrollment->participant->email ?? '-' }}
                            </td>

                            <td>
                                {{ $enrollment->participant->phone ?? '-' }}
                            </td>

                            <td>
                                {{ $enrollment->course->name ?? '-' }}
                            </td>

                            <td>
                                {{ $enrollment->course?->start_date
                                    ? $enrollment->course->start_date->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>
                                {{ $enrollment->enrolled_at
                                    ? \Carbon\Carbon::parse($enrollment->enrolled_at)->format('d-m-Y')
                                    : '-' }}
                            </td>

                            <td>

                                @if ($enrollment->status === 'confirmed')

                                    <span class="badge bg-success">
                                        Dikonfirmasi
                                    </span>

                                @elseif ($enrollment->status === 'pending')

                                    <span class="badge bg-warning text-dark">
                                        Menunggu
                                    </span>

                                @else

                                    <span class="badge bg-secondary">
                                        Dibatalkan
                                    </span>

                                @endif

                            </td>

                            {{-- Tombol aksi --}}
                            <td>

                                <div class="enrollment-row-actions">

                                    {{-- Tombol edit --}}
                                    <a href="{{ route('admin.enrollments.edit', $enrollment->id) }}"
                                       class="enrollment-btn-edit">
                                        Edit
                                    </a>

                                    {{-- Tombol hapus --}}
                                    <form action="{{ route('admin.enrollments.destroy', $enrollment->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus pendaftaran ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="enrollment-btn-delete">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center enrollment-empty">
                                Belum ada data pendaftaran kursus.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="enrollment-total">
            Total pendaftaran:
            <strong>{{ $enrollments->count() }}</strong> data
        </div>

    </div>

</div>

@endsection
