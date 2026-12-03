 @extends('layouts.admin')

@section('title', 'Edit Akun | KursusKu')
@section('page-heading', 'Edit Akun')

@section('content')

<style>
    .edit-account-page {
        padding: 10px 0 30px;
        color: #173b35;
    }

    .edit-account-header {
        background: linear-gradient(120deg, #103b34, #176b5d);
        color: white;
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 22px;
    }

    .edit-account-header h2 {
        font-size: 23px;
        font-weight: 800;
        margin: 0 0 7px;
    }

    .edit-account-header p {
        margin: 0;
        color: #d8e9e3;
        font-size: 13px;
    }

    .edit-account-card {
        background: white;
        border: 1px solid #e5ece8;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 5px 18px rgba(16, 59, 52, .04);
        max-width: 850px;
    }

    .edit-account-card h3 {
        font-size: 17px;
        font-weight: 800;
        color: #174b40;
        margin: 0 0 20px;
    }

    .edit-form-group {
        margin-bottom: 19px;
    }

    .edit-form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #38564d;
        margin-bottom: 8px;
    }

    .edit-form-group input,
    .edit-form-group select {
        width: 100%;
        min-height: 45px;
        padding: 10px 13px;
        border: 1px solid #dce6e1;
        border-radius: 10px;
        color: #29463f;
        background: #fff;
        outline: none;
        font-size: 13px;
    }

    .edit-form-group input:focus,
    .edit-form-group select:focus {
        border-color: #248574;
        box-shadow: 0 0 0 3px rgba(36, 133, 116, .1);
    }

    .edit-form-group .error-text {
        display: block;
        color: #c03939;
        font-size: 12px;
        margin-top: 6px;
    }

    .edit-help {
        color: #82908a;
        font-size: 12px;
        margin-top: 7px;
        line-height: 1.6;
    }

    .edit-alert {
        background: #fdeaea;
        color: #a52d2d;
        border-radius: 10px;
        padding: 13px 16px;
        margin-bottom: 18px;
        font-size: 13px;
    }

    .edit-account-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 25px;
    }

    .edit-account-btn {
        display: inline-flex;
        justify-content: center;
        align-items: center;
        padding: 11px 18px;
        border: none;
        border-radius: 9px;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .edit-account-btn.save {
        background: #176b5d;
        color: white;
    }

    .edit-account-btn.back {
        background: #edf2ef;
        color: #46645a;
    }

    @media (max-width: 600px) {
        .edit-account-card {
            padding: 18px;
        }

        .edit-account-header {
            padding: 21px;
        }
    }
</style>

<div class="edit-account-page">

    <div class="edit-account-header">
        <h2>Edit Akun Pengguna</h2>
        <p>Perbarui informasi akun dan hak akses pengguna KursusKu.</p>
    </div>

    <div class="edit-account-card">

        <h3>Formulir Edit Akun</h3>

        @if($errors->any())
            <div class="edit-alert">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul style="margin:8px 0 0;padding-left:20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ route('admin.users.update', $user) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="edit-form-group">
                <label for="name">Nama Lengkap</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
                @error('name')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="edit-form-group">
                <label for="email">Alamat Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    placeholder="Masukkan alamat email"
                    required
                >
                @error('email')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="edit-form-group">
                <label for="role">Role Akun</label>

                <select
                    name="role"
                    id="role"
                    required
                    {{ $user->id === auth()->id() ? 'disabled' : '' }}
                >
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>
                        Administrator
                    </option>

                    <option value="operator" @selected(old('role', $user->role) === 'operator')>
                        Operator
                    </option>

                    <option value="user" @selected(old('role', $user->role) === 'user')>
                        Peserta
                    </option>
                </select>

                @if($user->id === auth()->id())
                    <input type="hidden" name="role" value="admin">
                    <div class="edit-help">
                        Role akun admin yang sedang digunakan tidak dapat diubah melalui halaman ini.
                    </div>
                @else
                    <div class="edit-help">
                        Role menentukan hak akses pengguna di dalam sistem KursusKu.
                    </div>
                @endif

                @error('role')
                    <span class="error-text">{{ $message }}</span>
                @enderror
            </div>

            <div class="edit-account-actions">
                <button type="submit" class="edit-account-btn save">
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('admin.users.index') }}"
                    class="edit-account-btn back"
                >
                    Kembali
                </a>
            </div>

        </form>

    </div>
</div>

@endsection