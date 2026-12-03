 @extends('layouts.admin')

@section('title', 'Detail Akun | KursusKu')
@section('page-heading', 'Detail Akun')

@section('content')

<style>
    .account-detail {
        padding: 10px 0 30px;
        color: #173b35;
    }

    .detail-header {
        background: linear-gradient(120deg, #103b34, #176b5d);
        color: white;
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 22px;
    }

    .detail-header h2 {
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .detail-header p {
        margin: 0;
        color: #d8e9e3;
        font-size: 13px;
    }

    .detail-card {
        background: white;
        border: 1px solid #e5ece8;
        border-radius: 16px;
        padding: 23px;
        margin-bottom: 20px;
        box-shadow: 0 5px 18px rgba(16, 59, 52, .04);
    }

    .detail-card h3 {
        font-size: 16px;
        font-weight: 800;
        color: #174b40;
        margin: 0 0 18px;
    }

    .account-profile {
        display: flex;
        align-items: center;
        gap: 18px;
        margin-bottom: 22px;
    }

    .account-avatar {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        object-fit: cover;
        background: #e3f1eb;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #176b5d;
        font-size: 27px;
        font-weight: 800;
        flex-shrink: 0;
        overflow: hidden;
    }

    .account-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .account-name {
        font-size: 20px;
        font-weight: 800;
        color: #174b40;
    }

    .account-email {
        font-size: 13px;
        color: #82908a;
        margin-top: 4px;
        word-break: break-word;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 17px;
    }

    .detail-item {
        padding: 13px;
        border-radius: 11px;
        background: #f7faf8;
    }

    .detail-item span {
        display: block;
        font-size: 11px;
        color: #82908a;
        margin-bottom: 6px;
    }

    .detail-item strong {
        display: block;
        font-size: 13px;
        color: #294c42;
        word-break: break-word;
    }

    .role-badge {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }

    .role-admin {
        background: #fff2cf;
        color: #805d13;
    }

    .role-operator {
        background: #e6f1ff;
        color: #245e9a;
    }

    .role-user {
        background: #e1f5ed;
        color: #16705c;
    }

    .detail-table-wrap {
        overflow-x: auto;
    }

    .detail-table {
        width: 100%;
        min-width: 600px;
        border-collapse: collapse;
    }

    .detail-table th {
        background: #f6f9f7;
        color: #74847e;
        font-size: 11px;
        text-align: left;
        padding: 12px;
    }

    .detail-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #edf1ee;
        font-size: 12px;
        color: #38564d;
    }

    .empty-history {
        padding: 25px;
        text-align: center;
        background: #f7faf8;
        border-radius: 11px;
        color: #82908a;
        font-size: 13px;
    }

    .detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 20px;
    }

    .detail-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 16px;
        border-radius: 9px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        border: 0;
        cursor: pointer;
    }

    .detail-btn.back {
        background: #edf2ef;
        color: #46645a;
    }

    .detail-btn.edit {
        background: #fff1d2;
        color: #896014;
    }

    @media (max-width: 600px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-card {
            padding: 17px;
        }
    }
</style>

@php
    $roleLabel = match($user->role) {
        'admin' => 'Administrator',
        'operator' => 'Operator',
        default => 'Peserta',
    };

    $roleClass = match($user->role) {
        'admin' => 'role-admin',
        'operator' => 'role-operator',
        default => 'role-user',
    };

    $participant = $user->participant;
    $photo = $participant?->photo;
    $enrollments = $participant?->enrollments ?? collect();
@endphp

<div class="account-detail">

    <div class="detail-header">
        <h2>Detail Akun</h2>
        <p>Informasi lengkap akun pengguna KursusKu.</p>
    </div>

    <div class="detail-card">

        <div class="account-profile">
            <div class="account-avatar">
                @if($photo)
                    <img
                        src="{{ asset('storage/' . $photo) }}"
                        alt="Foto {{ $user->name }}"
                    >
                @else
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                @endif
            </div>

            <div>
                <div class="account-name">{{ $user->name }}</div>
                <div class="account-email">{{ $user->email }}</div>

                <div style="margin-top:9px;">
                    <span class="role-badge {{ $roleClass }}">
                        {{ $roleLabel }}
                    </span>
                </div>
            </div>
        </div>

        <h3>Informasi Akun</h3>

        <div class="detail-grid">
            <div class="detail-item">
                <span>ID Akun</span>
                <strong>#{{ $user->id }}</strong>
            </div>

            <div class="detail-item">
                <span>Nama Lengkap</span>
                <strong>{{ $user->name }}</strong>
            </div>

            <div class="detail-item">
                <span>Email</span>
                <strong>{{ $user->email }}</strong>
            </div>

            <div class="detail-item">
                <span>Role Pengguna</span>
                <strong>{{ $roleLabel }}</strong>
            </div>

            <div class="detail-item">
                <span>Tanggal Registrasi Akun</span>
                <strong>{{ $user->created_at?->format('d M Y, H:i') ?? '-' }}</strong>
            </div>

            <div class="detail-item">
                <span>Status Data Peserta</span>
                <strong>{{ $participant ? 'Terhubung dengan data peserta' : 'Belum memiliki data peserta' }}</strong>
            </div>
        </div>
    </div>

    @if($participant)
        <div class="detail-card">
            <h3>Informasi Data Peserta</h3>

            <div class="detail-grid">
                <div class="detail-item">
                    <span>Nama Peserta</span>
                    <strong>{{ $participant->name }}</strong>
                </div>

                <div class="detail-item">
                    <span>Email Peserta</span>
                    <strong>{{ $participant->email }}</strong>
                </div>

                <div class="detail-item">
                    <span>Nomor Telepon</span>
                    <strong>{{ $participant->phone ?: '-' }}</strong>
                </div>

                <div class="detail-item">
                    <span>Foto Profil</span>
                    <strong>{{ $participant->photo ? 'Tersedia' : 'Belum tersedia' }}</strong>
                </div>
            </div>
        </div>

        <div class="detail-card">
            <h3>Riwayat Pendaftaran Kursus</h3>

            @if($enrollments->isNotEmpty())
                <div class="detail-table-wrap">
                    <table class="detail-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Kursus</th>
                                <th>Status</th>
                                <th>Tanggal Pendaftaran</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($enrollments as $index => $enrollment)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        {{ $enrollment->course?->name ?? 'Kursus tidak tersedia' }}
                                    </td>
                                    <td>{{ ucfirst($enrollment->status ?? '-') }}</td>
                                    <td>
                                        {{ $enrollment->created_at?->format('d M Y') ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-history">
                    Peserta ini belum memiliki riwayat pendaftaran kursus.
                </div>
            @endif
        </div>
    @endif

    <div class="detail-actions">
        <a href="{{ route('admin.users.index') }}" class="detail-btn back">
            Kembali
        </a>

        <a href="{{ route('admin.users.edit', $user) }}" class="detail-btn edit">
            Edit Akun
        </a>
    </div>

</div>

@endsection