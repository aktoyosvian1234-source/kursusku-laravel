@extends('layouts.app')

@section('title', 'Edit Profil | KursusKu')

@section('content')

<style>
    .ke-page {
        background: #f4f7f6;
        min-height: 85vh;
        padding: 40px 0 60px;
    }

    .ke-container {
        max-width: 850px;
    }

    .ke-heading {
        color: #10302c;
        font-size: 25px;
        font-weight: 800;
    }

    .ke-muted {
        color: #82938f;
    }

    .ke-card {
        background: #fff;
        border: 1px solid #e4ece9;
        border-radius: 17px;
        box-shadow: 0 5px 20px rgba(16, 48, 44, .04);
        overflow: hidden;
    }

    .ke-cover {
        background:
            radial-gradient(circle at 90% 10%, rgba(251,191,36,.25), transparent 25%),
            linear-gradient(115deg, #092e2a, #0f766e);
        padding: 28px 30px;
        color: white;
    }

    .ke-cover h4 {
        font-size: 19px;
        font-weight: 800;
        margin-bottom: 6px;
    }

    .ke-cover p {
        color: rgba(255,255,255,.75);
        font-size: 12px;
        margin: 0;
    }

    .ke-body {
        padding: 30px;
    }

    .ke-label {
        color: #36574f;
        font-size: 12px;
        font-weight: 750;
        margin-bottom: 8px;
    }

    .ke-input {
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

    .ke-input:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(15,118,110,.10);
        background: white;
    }

    .ke-input.is-invalid {
        border-color: #dc3545;
    }

    .ke-error {
        color: #dc3545;
        font-size: 11px;
        margin-top: 6px;
    }

    .ke-help {
        color: #91a09c;
        font-size: 11px;
        margin-top: 6px;
    }

    .ke-divider {
        border: 0;
        border-top: 1px solid #edf1ef;
        margin: 25px 0;
    }

    .ke-btn {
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

    .ke-btn-primary {
        color: white;
        background: #0f766e;
    }

    .ke-btn-primary:hover {
        color: white;
        background: #115e59;
        transform: translateY(-1px);
    }

    .ke-btn-light {
        color: #42645b;
        background: #f1f6f4;
    }

    .ke-btn-light:hover {
        color: #0f766e;
        background: #e4f1ed;
    }

    .ke-note {
        background: #f0f8f5;
        border: 1px solid #dcefe7;
        border-radius: 10px;
        padding: 13px 15px;
        color: #477064;
        font-size: 11px;
        line-height: 1.6;
    }

    @media(max-width: 576px) {
        .ke-page {
            padding: 25px 0 40px;
        }

        .ke-heading {
            font-size: 22px;
        }

        .ke-cover {
            padding: 23px 20px;
        }

        .ke-body {
            padding: 22px 18px;
        }

        .ke-actions {
            display: flex;
            flex-direction: column-reverse;
        }

        .ke-actions .ke-btn {
            width: 100%;
        }
    }
</style>

<div class="ke-page">
    <div class="container ke-container">

        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between
                    align-items-center gap-3 mb-4">

            <div>
                <h2 class="ke-heading mb-1">Edit Profil</h2>
                <p class="ke-muted small mb-0">
                    Perbarui informasi akun dan data pribadi Anda.
                </p>
            </div>

            <a href="{{ route('profile') }}" class="ke-btn ke-btn-light">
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

        <div class="ke-card">

            <div class="ke-cover">
                <h4>Informasi Akun</h4>
                <p>
                    Pastikan informasi yang Anda masukkan sudah benar.
                </p>
            </div>

            <div class="ke-body">

                <form action="{{ route('profile.update') }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    {{-- Nama --}}
                    <div class="mb-4">
                        <label for="name" class="ke-label">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               id="name"
                               name="name"
                               class="ke-input @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}"
                               placeholder="Masukkan nama lengkap"
                               required
                               minlength="3"
                               maxlength="150">

                        @error('name')
                            <div class="ke-error">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="mb-4">
                        <label for="email" class="ke-label">
                            Alamat Email
                        </label>

                        <input type="email"
                               id="email"
                               name="email"
                               class="ke-input @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}"
                               placeholder="nama@email.com"
                               required
                               maxlength="150">

                        @error('email')
                            <div class="ke-error">{{ $message }}</div>
                        @enderror

                        <div class="ke-help">
                            Email digunakan untuk masuk ke akun KursusKu.
                        </div>
                    </div>

                    {{-- Nomor HP --}}
                    <div class="mb-4">
                        <label for="phone" class="ke-label">
                            Nomor HP
                        </label>

                        <input type="tel"
                               id="phone"
                               name="phone"
                               class="ke-input @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $participant?->phone) }}"
                               placeholder="Contoh: 081234567890"
                               required
                               maxlength="20">

                        @error('phone')
                            <div class="ke-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="ke-note">
                        <strong>Informasi:</strong>
                        Perubahan nama dan email akan otomatis diperbarui
                        pada data akun serta data peserta. Kata sandi Anda
                        tidak akan berubah.
                    </div>

                    <hr class="ke-divider">

                    <div class="ke-actions d-flex justify-content-end
                                flex-wrap gap-2">

                        <a href="{{ route('profile') }}"
                           class="ke-btn ke-btn-light">
                            Batal
                        </a>

                        <button type="submit"
                                class="ke-btn ke-btn-primary">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
