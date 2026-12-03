@extends('layouts.admin')

@section('title', 'Manajemen Akun | KursusKu')
@section('page-heading', 'Manajemen Akun')

@section('content')

<style>
    .users-page {
        padding: 10px 0 30px;
        color: #173b35;
    }

    .users-header {
        background: linear-gradient(120deg, #103b34, #176b5d);
        color: #fff;
        padding: 28px;
        border-radius: 18px;
        margin-bottom: 24px;
    }

    .users-header h2 {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 8px;
    }

    .users-header p {
        margin: 0;
        color: #d8e9e3;
        font-size: 14px;
    }

    .users-back-btn {
        display: inline-block;
        background: #fbbf24;
        color: #173b35;
        padding: 11px 18px;
        border-radius: 10px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
        transition: .2s;
    }

    .users-back-btn:hover {
        background: #fcd34d;
        color: #173b35;
        transform: translateY(-2px);
    }

    .users-stats {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .user-stat {
        background: #fff;
        border: 1px solid #e4ece8;
        border-radius: 15px;
        padding: 20px;
        box-shadow: 0 5px 18px rgba(16, 59, 52, .04);
    }

    .user-stat span {
        display: block;
        color: #71817b;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .user-stat strong {
        font-size: 27px;
        font-weight: 800;
        color: #16483e;
    }

    .users-panel {
        background: #fff;
        border: 1px solid #e5ece8;
        border-radius: 17px;
        padding: 22px;
        box-shadow: 0 5px 18px rgba(16, 59, 52, .04);
    }

    .users-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }

    .users-toolbar input,
    .users-toolbar select {
        min-height: 43px;
        border: 1px solid #dce6e1;
        border-radius: 10px;
        padding: 8px 13px;
        color: #29463f;
        background: #fff;
        outline: none;
    }

    .users-toolbar input {
        flex: 1;
        min-width: 210px;
    }

    .users-toolbar input:focus,
    .users-toolbar select:focus {
        border-color: #248574;
        box-shadow: 0 0 0 3px rgba(36, 133, 116, .1);
    }

    .btn-user {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border-radius: 9px;
        text-decoration: none;
        border: 0;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-detail {
        background: #e7f3ef;
        color: #176b5d;
    }

    .btn-edit {
        background: #fff4dc;
        color: #946719;
    }

    .btn-delete {
        background: #fdeaea;
        color: #b83d3d;
    }

    .users-table-wrap {
        width: 100%;
        overflow-x: auto;
    }

    .users-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 760px;
    }

    .users-table th {
        text-align: left;
        padding: 13px 12px;
        color: #74847e;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        background: #f6f9f7;
        border-bottom: 1px solid #e7eeea;
    }

    .users-table td {
        padding: 15px 12px;
        border-bottom: 1px solid #edf1ee;
        font-size: 13px;
        vertical-align: middle;
    }

    .user-name {
        font-weight: 700;
        color: #214b40;
    }

    .user-email {
        color: #82908a;
        font-size: 12px;
        margin-top: 3px;
    }

    .role-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
    }

    .role-admin {
        color: #805d13;
        background: #fff2cf;
    }

    .role-operator {
        color: #245e9a;
        background: #e6f1ff;
    }

    .role-user {
        color: #16705c;
        background: #e1f5ed;
    }

    .user-actions {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .user-actions form {
        margin: 0;
    }

    .users-empty {
        text-align: center;
        padding: 35px 15px;
        color: #82908a;
    }

    .users-pagination {
        margin-top: 20px;
    }

    .users-alert {
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .users-alert.success {
        color: #176b45;
        background: #e5f6ec;
    }

    .users-alert.error {
        color: #a52d2d;
        background: #fdeaea;
    }

    @media (max-width: 850px) {
        .users-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 520px) {
        .users-header {
            padding: 22px;
        }

        .users-stats {
            gap: 10px;
        }

        .user-stat {
            padding: 15px;
        }

        .user-stat strong {
            font-size: 23px;
        }

        .users-panel {
            padding: 15px;
        }

        .users-back-btn {
            align-self: flex-start;
        }
    }
</style>

<div class="users-page">

    <div class="users-header">
        <div class="d-flex flex-column flex-md-row
            justify-content-between align-items-md-center gap-3">

            <div>
                <h2>Manajemen Akun KursusKu</h2>
                <p>Kelola akun administrator, operator, dan peserta dalam satu halaman.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="users-back-btn">
                &larr; Kembali ke Dashboard
            </a>

        </div>
    </div>

    @if(session('success'))
        <div class="users-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="users-alert error">
            {{ session('error') }}
        </div>
    @endif

    <div class="users-stats">
        <div class="user-stat">
            <span>Total Akun</span>
            <strong>{{ $stats['total'] }}</strong>
        </div>

        <div class="user-stat">
            <span>Administrator</span>
            <strong>{{ $stats['admin'] }}</strong>
        </div>

        <div class="user-stat">
            <span>Operator</span>
            <strong>{{ $stats['operator'] }}</strong>
        </div>

        <div class="user-stat">
            <span>Peserta</span>
            <strong>{{ $stats['user'] }}</strong>
        </div>
    </div>

    <div class="users-panel">

        <h3 style="font-size:17px;font-weight:800;margin:0 0 18px;">
            Daftar Seluruh Akun
        </h3>

        <form action="{{ route('admin.users.index') }}" method="GET" class="users-toolbar">

            <input
                type="text"
                name="search"
                placeholder="Cari nama atau email..."
                value="{{ request('search') }}"
            >

            <select name="role">
                <option value="">Semua Role</option>
                <option value="admin" @selected(request('role') === 'admin')>Administrator</option>
                <option value="operator" @selected(request('role') === 'operator')>Operator</option>
                <option value="user" @selected(request('role') === 'user')>Peserta</option>
            </select>

            <button type="submit" class="btn-user btn-detail">
                Cari
            </button>

            @if(request()->hasAny(['search', 'role']))
                <a href="{{ route('admin.users.index') }}" class="btn-user btn-edit">
                    Reset
                </a>
            @endif

        </form>

        <div class="users-table-wrap">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Akun</th>
                        <th>Role</th>
                        <th>Data Peserta</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $index => $account)
                        <tr>
                            <td>{{ $users->firstItem() + $index }}</td>

                            <td>
                                <div class="user-name">
                                    {{ $account->name }}
                                </div>
                                <div class="user-email">
                                    {{ $account->email }}
                                </div>
                            </td>

                            <td>
                                @if($account->role === 'admin')
                                    <span class="role-badge role-admin">Administrator</span>
                                @elseif($account->role === 'operator')
                                    <span class="role-badge role-operator">Operator</span>
                                @else
                                    <span class="role-badge role-user">Peserta</span>
                                @endif
                            </td>

                            <td>
                                @if($account->participant)
                                    <span style="color:#16805f;font-weight:700;">
                                        Terhubung
                                    </span>
                                @else
                                    <span style="color:#9a8270;">
                                        Belum terhubung
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="user-actions">

                                    <a
                                        href="{{ route('admin.users.show', $account) }}"
                                        class="btn-user btn-detail"
                                    >
                                        Detail
                                    </a>

                                    <a
                                        href="{{ route('admin.users.edit', $account) }}"
                                        class="btn-user btn-edit"
                                    >
                                        Edit
                                    </a>

                                    @if($account->id !== auth()->id())
                                        <form
                                            action="{{ route('admin.users.destroy', $account) }}"
                                            method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun {{ addslashes($account->name) }}? Data riwayat pendaftaran peserta akan tetap dipertahankan.')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn-user btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="users-empty">
                                    <strong>Tidak ada akun ditemukan.</strong>
                                    <div style="font-size:12px;margin-top:5px;">
                                        Coba gunakan kata kunci atau filter yang berbeda.
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="users-pagination">
            {{ $users->links() }}
        </div>

    </div>
</div>

@endsection
