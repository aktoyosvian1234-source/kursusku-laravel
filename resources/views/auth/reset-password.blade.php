
@extends('layouts.app')

@section('title', 'Buat Password Baru | KursusKu')

@section('content')
<div class="container py-5">
    <div class="mx-auto p-4 bg-white rounded-4 shadow-sm"
         style="max-width: 440px;">

        <h3 class="fw-bold text-center mb-2" style="color:#0b2e2b;">
            Buat Password Baru
        </h3>

        <p class="text-muted text-center mb-4">
            Masukkan password baru untuk akun Anda.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat Email</label>
                <input type="email" name="email"
                       class="form-control"
                       value="{{ old('email', $email) }}"
                       required readonly>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password Baru</label>
                <input type="password" name="password"
                       class="form-control"
                       placeholder="Minimal 8 karakter"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Konfirmasi Password
                </label>
                <input type="password" name="password_confirmation"
                       class="form-control"
                       placeholder="Ulangi password baru"
                       required>
            </div>

            <button type="submit"
                    class="btn w-100 text-white fw-bold"
                    style="background:#0b2e2b;">
                Simpan Password Baru
            </button>
        </form>
    </div>
</div>
@endsection
