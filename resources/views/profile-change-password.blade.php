@extends('layouts.app')

@section('title', 'Ganti Password | KursusKu')

@section('content')

<style>
    .kc-page {
        background: #f4f7f6;
        min-height: 85vh;
        padding: 40px 0 60px;
    }

    .kc-container {
        max-width: 850px;
    }

    .kc-heading {
        color: #10302c;
        font-size: 25px;
        font-weight: 800;
    }

    .kc-muted {
        color: #82938f;
    }

    .kc-card {
        background: #fff;
        border: 1px solid #e4ece9;
        border-radius: 17px;
        box-shadow: 0 5px 20px rgba(16, 48, 44, .04);
        overflow: hidden;
    }

    .kc-cover {
        background:
            radial-gradient(circle at 90% 10%, rgba(251,191,36,.25), transparent 25%),
            linear-gradient(115deg, #092e2a, #0f766e);
        padding: 28px 30px;
        color: white;
    }

    .kc-cover h4 {
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .kc-cover p {
        color: rgba(255,255,255,.75);
        font-size: 12px;
        margin: 0;
    }

    .kc-body {
        padding: 30px;
    }

    .kc-label {
        color: #36574f;
        font-size: 12px;
        font-weight: 750;
        margin-bottom: 8px;
    }

    .kc-input {
        width: 100%;
        border: 1px solid #dce8e4;
        background: #fbfdfc;
        border-radius: 10px;
        padding: 12px 14px;
        color: #183b35;
        font-size: 13px;
        outline: none;
        transition: .2s;
    }

    .kc-input:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(15,118,110,.10);
        background: white;
    }

    .kc-input.is-invalid {
        border-color: #dc3545;
    }

    .kc-error {
        color: #dc3545;
        font-size: 11px;
        margin-top: 6px;
    }

    .kc-help {
        color: #91a09c;
        font-size: 11px;
        margin-top: 6px;
    }

    .kc-divider {
        border: 0;
        border-top: 1px solid #edf1ef;
        margin: 25px 0;
    }

    .kc-btn {
        border: 0;
        border-radius: 9px;
        padding: 11px 17px;
        font-size: 12px;
        font-weight: 750;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        text-decoration: none;
        transition: .2s;
    }

    .kc-btn-primary {
        color: white;
        background: #0f766e;
    }

    .kc-btn-primary:hover {
        color: white;
        background: #115e59;
        transform: translateY(-1px);
    }

    .kc-btn-light {
        color: #42645b;
        background: #f1f6f4;
    }

    .kc-btn-light:hover {
        color: #0f766e;
        background: #e4f1ed;
    }

    .kc-note {
        background: #f0f8f5;
        border: 1px solid #dcefe7;
        border-radius: 10px;
        padding: 13px 15px;
        color: #477064;
        font-size: 11px;
        line-height: 1.7;
    }

    @media(max-width: 576px) {
        .kc-page {
            padding: 25px 0 40px;
        }

        .kc-heading {
            font-size: 22px;
        }

        .kc-cover {
            padding: 23px 20px;
        }

        .kc-body {
            padding: 22px 18px;
        }

        .kc-actions {
            display: flex;
            flex-direction: column-reverse;
        }

        .kc-actions .kc-btn {
            width: 100%;
        }
    }
</style>

<div class="kc-page">
    <div class="container kc-container">

        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between
                    align-items-center gap-3 mb-4">

            <div>
                <h2 class="kc-heading mb-1">Ganti Password</h2>
                <p class="kc-muted small mb-0">
                    Perbarui kata sandi untuk menjaga keamanan akun Anda.
                </p>
            </div>

            <a href="{{ route('profile') }}" class="kc-btn kc-btn-light">
                ← Kembali ke Profil
            </a>
        </div>

        {{-- Pesan error --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data Anda.</strong>
                <ul class="mb-0 mt-2 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="kc-card">

            <div class="kc-cover">
                <h4>Keamanan Akun</h4>
                <p>
                    Gunakan password yang kuat dan tidak mudah ditebak.
                </p>
            </div>

            <div class="kc-body">

                <form action="{{ route('profile.password.update') }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    {{-- Password Lama --}}
                    <div class="mb-4">
                        <label for="current_password" class="kc-label">
                            Password Lama
                        </label>

                        <input type="password"
                               id="current_password"
                               name="current_password"
                               class="kc-input @error('current_password') is-invalid @enderror"
                               placeholder="Masukkan password lama"
                               autocomplete="current-password"
                               required>

                        @error('current_password')
                            <div class="kc-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div class="mb-4">
                        <label for="password" class="kc-label">
                            Password Baru
                        </label>

                        <input type="password"
                               id="password"
                               name="password"
                               class="kc-input @error('password') is-invalid @enderror"
                               placeholder="Masukkan password baru"
                               minlength="8"
                               autocomplete="new-password"
                               required>

                        @error('password')
                            <div class="kc-error">{{ $message }}</div>
                        @enderror

                        <div class="kc-help">
                            Password baru minimal terdiri dari 8 karakter.
                        </div>
                    </div>

                    {{-- Konfirmasi Password --}}
                    <div class="mb-4">
                        <label for="password_confirmation" class="kc-label">
                            Konfirmasi Password Baru
                        </label>

                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="kc-input"
                               placeholder="Ulangi password baru"
                               minlength="8"
                               autocomplete="new-password"
                               required>
                    </div>

                    <div class="kc-note">
                        <strong>Tips keamanan:</strong>
                        Gunakan kombinasi huruf besar, huruf kecil, angka,
                        dan simbol. Jangan menggunakan password yang sama
                        dengan akun lain.
                    </div>

                    <hr class="kc-divider">

                    <div class="kc-actions d-flex justify-content-end
                                flex-wrap gap-2">

                        <a href="{{ route('profile') }}"
                           class="kc-btn kc-btn-light">
                            Batal
                        </a>

                        <button type="submit"
                                class="kc-btn kc-btn-primary">
                            Simpan Password Baru
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
