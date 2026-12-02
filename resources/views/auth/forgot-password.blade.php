
@extends('layouts.app')

@section('title', 'Lupa Password | KursusKu')

@section('content')
<div class="container py-5">
    <div class="mx-auto p-4 bg-white rounded-4 shadow-sm"
         style="max-width: 440px;">

        <h3 class="fw-bold text-center mb-2" style="color:#0b2e2b;">
            Lupa Password?
        </h3>

        <p class="text-muted text-center mb-4">
            Masukkan email akun Anda untuk menerima tautan reset password.
        </p>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">
                    Alamat Email
                </label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email terdaftar"
                    required
                    autofocus
                >
            </div>

            <button type="submit" class="btn w-100 text-white fw-bold"
                    style="background:#0b2e2b;">
                Kirim Tautan Reset
            </button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('login') }}"
               class="text-decoration-none fw-semibold"
               style="color:#0b6b5e;">
                Kembali ke Login
            </a>
        </div>
    </div>
</div>
@endsection
