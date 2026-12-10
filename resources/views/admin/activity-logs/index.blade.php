
@extends('layouts.admin')

@section('title', 'Log Aktivitas | KursusKu')
@section('page-heading', 'Log Aktivitas')

@section('content')

<style>
    .activity-page { color: #173e37; }

    .activity-heading {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        margin-bottom: 26px;
    }

    .activity-heading h2 {
        font-size: 24px;
        font-weight: 800;
        margin: 0 0 7px;
        color: #0b2f2c;
    }

    .activity-heading p {
        color: #71817d;
        font-size: 13px;
        margin: 0;
    }

    .activity-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 12px;
        border-radius: 9px;
        background: #fff5d6;
        color: #80600e;
        font-size: 11px;
        font-weight: 800;
    }

    .activity-stats {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 24px;
    }

    .activity-stat {
        background: white;
        border: 1px solid #e8efec;
        border-radius: 15px;
        padding: 19px;
        box-shadow: 0 4px 14px rgba(11,47,44,.035);
    }

    .activity-stat-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .activity-stat-icon {
        width: 38px;
        height: 38px;
        display: grid;
        place-items: center;
        border-radius: 11px;
        font-size: 18px;
        background: #e9f5f2;
        color: #0f766e;
    }

    .activity-stat:nth-child(2) .activity-stat-icon {
        background: #eaf1ff;
        color: #3764b5;
    }

    .activity-stat:nth-child(3) .activity-stat-icon {
        background: #e8f7ed;
        color: #23834a;
    }

    .activity-stat:nth-child(4) .activity-stat-icon {
        background: #fff5df;
        color: #a87512;
    }

    .activity-stat:nth-child(5) .activity-stat-icon {
        background: #ffeded;
        color: #c44c4c;
    }

    .activity-stat small {
        color: #82908c;
        font-size: 11px;
        font-weight: 700;
    }

    .activity-stat h3 {
        margin: 0;
        font-size: 25px;
        font-weight: 800;
        color: #173e37;
    }

    .activity-filter-card,
    .activity-table-card {
        background: white;
        border: 1px solid #e8efec;
        border-radius: 15px;
        box-shadow: 0 4px 14px rgba(11,47,44,.035);
    }

    .activity-filter-card {
        padding: 19px;
        margin-bottom: 20px;
    }

    .activity-filter-title {
        font-size: 14px;
        font-weight: 800;
        margin-bottom: 14px;
        color: #173e37;
    }

    .activity-filter-form {
        display: grid;
        grid-template-columns: minmax(200px, 1fr) repeat(3, minmax(140px, 190px)) auto auto;
        align-items: center;
        gap: 12px;
    }

    .activity-input,
    .activity-select {
        width: 100%;
        min-height: 43px;
        border: 1px solid #dce7e2;
        border-radius: 9px;
        padding: 10px 13px;
        font-family: inherit;
        font-size: 12px;
        color: #173e37;
        outline: none;
        background: #fff;
    }

    .activity-input:focus,
    .activity-select:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(15,118,110,.08);
    }

    .activity-btn {
        min-height: 43px;
        padding: 0 18px;
        border: none;
        border-radius: 9px;
        background: #0b3b34;
        color: white;
        font-family: inherit;
        font-size: 12px;
        font-weight: 800;
        cursor: pointer;
        transition: .2s;
    }

    .activity-btn:hover { background: #0f766e; }

    .activity-reset {
        min-height: 43px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 15px;
        border-radius: 9px;
        border: 1px solid #dce7e2;
        color: #64746f;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .activity-reset:hover {
        background: #f4f8f7;
        color: #0b3b34;
    }

    .activity-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 22px;
        border-bottom: 1px solid #edf1ef;
    }

    .activity-table-header h4 {
        margin: 0 0 5px;
        font-size: 15px;
        font-weight: 800;
        color: #173e37;
    }

    .activity-table-header p {
        margin: 0;
        font-size: 11px;
        color: #82908c;
    }

    .activity-total {
        padding: 7px 11px;
        border-radius: 8px;
        background: #eaf5f2;
        color: #0f766e;
        font-size: 11px;
        font-weight: 800;
    }

    .activity-table-wrap { overflow-x: auto; }

    .activity-table {
        width: 100%;
        min-width: 1120px;
        border-collapse: collapse;
    }

    .activity-table th {
        padding: 14px 16px;
        background: #f8faf9;
        color: #82908c;
        font-size: 10px;
        font-weight: 800;
        text-align: left;
        text-transform: uppercase;
        letter-spacing: .6px;
        white-space: nowrap;
    }

    .activity-table td {
        padding: 16px;
        border-top: 1px solid #edf1ef;
        font-size: 12px;
        color: #52635e;
        vertical-align: middle;
    }

    .activity-table tbody tr:hover { background: #fbfdfc; }

    .activity-user {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 160px;
    }

    .activity-user-avatar {
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        display: grid;
        place-items: center;
        border-radius: 10px;
        background: #eaf5f2;
        color: #0f766e;
        font-size: 13px;
        font-weight: 800;
    }

    .activity-user-name {
        color: #173e37;
        font-size: 12px;
        font-weight: 800;
    }

    .activity-user-email {
        color: #9aa6a2;
        font-size: 10px;
        margin-top: 3px;
    }

    .activity-description {
        color: #435650;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.6;
        max-width: 300px;
    }

    .activity-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 10px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 800;
        white-space: nowrap;
    }

    .badge-login { background: #eaf1ff; color: #3764b5; }
    .badge-logout { background: #f0edff; color: #7354b5; }
    .badge-create { background: #e8f7ed; color: #23834a; }
    .badge-update { background: #fff5df; color: #a87512; }
    .badge-delete { background: #ffeded; color: #c44c4c; }

    .role-admin {
        background: #eaf1ff;
        color: #3764b5;
    }

    .role-operator {
        background: #e8f7ed;
        color: #23834a;
    }

    .activity-date {
        color: #52635e;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .activity-time {
        display: block;
        margin-top: 4px;
        color: #9aa6a2;
        font-size: 10px;
        font-weight: 500;
    }

    .activity-ip {
        font-family: monospace;
        font-size: 11px;
        color: #52635e;
        white-space: nowrap;
    }

    .activity-module {
        display: inline-flex;
        padding: 5px 9px;
        border-radius: 7px;
        background: #f0f5f3;
        color: #42645a;
        font-size: 10px;
        font-weight: 800;
    }

    .activity-empty {
        padding: 55px 20px !important;
        text-align: center;
    }

    .activity-empty-icon {
        width: 55px;
        height: 55px;
        display: grid;
        place-items: center;
        margin: 0 auto 14px;
        border-radius: 16px;
        background: #eaf5f2;
        color: #0f766e;
        font-size: 24px;
    }

    .activity-empty strong {
        display: block;
        color: #173e37;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .activity-empty span {
        color: #82908c;
        font-size: 11px;
    }

    .activity-pagination {
        padding: 18px 22px;
        border-top: 1px solid #edf1ef;
    }

    .activity-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .activity-pagination p {
        font-size: 11px;
        color: #82908c;
    }

    @media (max-width: 1200px) {
        .activity-filter-form {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .activity-search-wrap { grid-column: span 3; }
    }

    @media (max-width: 1100px) {
        .activity-stats {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 700px) {
        .activity-heading { flex-direction: column; }

        .activity-stats {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .activity-stat { padding: 14px; }
        .activity-stat h3 { font-size: 22px; }

        .activity-filter-form {
            display: flex;
            flex-direction: column;
            align-items: stretch;
        }

        .activity-btn,
        .activity-reset { width: 100%; }

        .activity-table-header { padding: 16px; }
        .activity-pagination { padding: 15px; }
    }
</style>

<div class="activity-page">

    {{-- JUDUL HALAMAN --}}
    <div class="activity-heading">
        <div>
            <h2>Riwayat Aktivitas</h2>
            <p>Pantau seluruh aktivitas Administrator dan Operator di sistem KursusKu.</p>
        </div>

        <div class="activity-label">
            MONITORING SISTEM
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="activity-stats">

        <div class="activity-stat">
            <div class="activity-stat-top">
                <small>Total Aktivitas</small>
                <div class="activity-stat-icon">▤</div>
            </div>
            <h3>{{ number_format($stats['total']) }}</h3>
        </div>

        <div class="activity-stat">
            <div class="activity-stat-top">
                <small>Login</small>
                <div class="activity-stat-icon">↪</div>
            </div>
            <h3>{{ number_format($stats['login']) }}</h3>
        </div>

        <div class="activity-stat">
            <div class="activity-stat-top">
                <small>Penambahan</small>
                <div class="activity-stat-icon">＋</div>
            </div>
            <h3>{{ number_format($stats['create']) }}</h3>
        </div>

        <div class="activity-stat">
            <div class="activity-stat-top">
                <small>Perubahan</small>
                <div class="activity-stat-icon">✎</div>
            </div>
            <h3>{{ number_format($stats['update']) }}</h3>
        </div>

        <div class="activity-stat">
            <div class="activity-stat-top">
                <small>Penghapusan</small>
                <div class="activity-stat-icon">⌫</div>
            </div>
            <h3>{{ number_format($stats['delete']) }}</h3>
        </div>

    </div>

    {{-- PENCARIAN DAN FILTER --}}
    <div class="activity-filter-card">

        <div class="activity-filter-title">
            Cari dan Filter Aktivitas
        </div>

        <form action="{{ route('admin.activity-logs.index') }}"
              method="GET"
              class="activity-filter-form">

            <div class="activity-search-wrap">
                <input
                    type="text"
                    name="q"
                    class="activity-input"
                    placeholder="Cari nama, email, deskripsi, atau IP..."
                    value="{{ $q }}"
                >
            </div>

            <select name="action" class="activity-select">
                <option value="">Semua Aktivitas</option>
                <option value="CREATE" {{ $action === 'CREATE' ? 'selected' : '' }}>CREATE</option>
                <option value="UPDATE" {{ $action === 'UPDATE' ? 'selected' : '' }}>UPDATE</option>
                <option value="DELETE" {{ $action === 'DELETE' ? 'selected' : '' }}>DELETE</option>
                <option value="LOGIN" {{ $action === 'LOGIN' ? 'selected' : '' }}>LOGIN</option>
                <option value="LOGOUT" {{ $action === 'LOGOUT' ? 'selected' : '' }}>LOGOUT</option>
            </select>

            <select name="role" class="activity-select">
                <option value="">Semua Role</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="operator" {{ $role === 'operator' ? 'selected' : '' }}>Operator</option>
            </select>

            <select name="module" class="activity-select">
                <option value="">Semua Modul</option>
                <option value="Course" {{ $module === 'Course' ? 'selected' : '' }}>Course</option>
                <option value="Participant" {{ $module === 'Participant' ? 'selected' : '' }}>Participant</option>
                <option value="Enrollment" {{ $module === 'Enrollment' ? 'selected' : '' }}>Enrollment</option>
            </select>

            <button type="submit" class="activity-btn">
                Cari
            </button>

            <a href="{{ route('admin.activity-logs.index') }}"
               class="activity-reset">
                Reset
            </a>

        </form>
    </div>

    {{-- TABEL AKTIVITAS --}}
    <div class="activity-table-card">

        <div class="activity-table-header">
            <div>
                <h4>Daftar Riwayat Aktivitas</h4>
                <p>Catatan aktivitas yang tersimpan dalam database.</p>
            </div>

            <div class="activity-total">
                {{ number_format($activityLogs->total()) }} Data
            </div>
        </div>

        <div class="activity-table-wrap">

            <table class="activity-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Action</th>
                        <th>Modul</th>
                        <th>Record ID</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                        <th>Waktu Aktivitas</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($activityLogs as $log)

                        @php
                            $currentAction = strtoupper($log->action);

                            $actionLabels = [
                                'LOGIN' => 'Login',
                                'LOGOUT' => 'Logout',
                                'CREATE' => 'CREATE',
                                'UPDATE' => 'UPDATE',
                                'DELETE' => 'DELETE',
                            ];

                            $actionClasses = [
                                'LOGIN' => 'badge-login',
                                'LOGOUT' => 'badge-logout',
                                'CREATE' => 'badge-create',
                                'UPDATE' => 'badge-update',
                                'DELETE' => 'badge-delete',
                            ];

                            $currentRole = $log->role ?? $log->user?->role ?? null;

                            $moduleName = $log->subject_type
                                ? class_basename($log->subject_type)
                                : '-';
                        @endphp

                        <tr>

                            <td>
                                {{ $activityLogs->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="activity-user">

                                    <div class="activity-user-avatar">
                                        {{ strtoupper(substr($log->user?->name ?? 'P', 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="activity-user-name">
                                            {{ $log->user?->name ?? 'Pengguna dihapus' }}
                                        </div>

                                        <div class="activity-user-email">
                                            {{ $log->user?->email ?? 'Tidak tersedia' }}
                                        </div>
                                    </div>

                                </div>
                            </td>

                            <td>
                                @if ($currentRole)
                                    <span class="activity-badge {{ $currentRole === 'admin' ? 'role-admin' : 'role-operator' }}">
                                        {{ ucfirst($currentRole) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                <span class="activity-badge {{ $actionClasses[$currentAction] ?? 'badge-login' }}">
                                    {{ $actionLabels[$currentAction] ?? $currentAction }}
                                </span>
                            </td>

                            <td>
                                <span class="activity-module">
                                    {{ $moduleName }}
                                </span>
                            </td>

                            <td>
                                {{ $log->subject_id ?? '-' }}
                            </td>

                            <td>
                                <div class="activity-description">
                                    {{ $log->description }}
                                </div>
                            </td>

                            <td>
                                <span class="activity-ip">
                                    {{ $log->ip_address ?? '-' }}
                                </span>
                            </td>

                            <td>
                                <div class="activity-date">
                                    {{ $log->created_at?->timezone('Asia/Jakarta')->format('d M Y') ?? '-' }}
                                </div>

                                <span class="activity-time">
                                    {{ $log->created_at?->timezone('Asia/Jakarta')->format('H:i:s') ?? '-' }} WIB
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="activity-empty">

                                <div class="activity-empty-icon">▤</div>

                                <strong>Belum Ada Aktivitas</strong>

                                <span>
                                    Tidak ditemukan data aktivitas yang sesuai dengan pencarian.
                                </span>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if ($activityLogs->hasPages())
            <div class="activity-pagination">
                {{ $activityLogs->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
