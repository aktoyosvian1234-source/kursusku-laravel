
@extends('layouts.app')

@section('title', 'Login | KursusKu')

@push('styles')
<style>
    .login-section {
        min-height: 78vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 3rem 1rem;
        background: #f5f7f6;
    }

    .login-card {
        width: 100%;
        max-width: 440px;
        background: #fff;
        padding: 2.5rem;
        border-radius: 18px;
        box-shadow: 0 12px 40px rgba(11, 46, 43, .09);
    }

    .login-brand {
        text-align: center;
        margin-bottom: 2rem;
    }

    .login-brand h2 {
        color: #0b2e2b;
        font-weight: 800;
    }

    .login-brand h2 span {
        color: #fbbf24;
    }

    .login-brand p {
        color: #718096;
        font-size: .9rem;
    }

    .login-label {
        color: #263b38;
        font-weight: 700;
        font-size: .88rem;
        margin-bottom: .5rem;
    }

    .login-input {
        width: 100%;
        padding: .8rem 1rem;
        border: 1px solid #dce5e2;
        border-radius: 9px;
        outline: none;
    }

    .login-input:focus {
        border-color: #0b6b5e;
        box-shadow: 0 0 0 3px rgba(11, 107, 94, .1);
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper .login-input {
        padding-right: 4.5rem;
    }

    .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #0b6b5e;
        font-size: .82rem;
        font-weight: 700;
    }

    .login-button {
        width: 100%;
        border: none;
        border-radius: 9px;
        padding: .85rem;
        background: #0b2e2b;
        color: #fff;
        font-weight: 800;
        margin-top: 1.2rem;
    }

    .login-button:hover {
        background: #145047;
    }

    .login-extra {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: .5rem;
        margin-top: 1rem;
        font-size: .85rem;
    }

    .login-extra a {
        color: #0b6b5e;
        font-weight: 700;
        text-decoration: none;
    }

    .login-error {
        color: #dc3545;
        font-size: .82rem;
        margin-top: .35rem;
    }
</style>
@endpush

@section('content')

<section class="login-section">
    <div class="login-card">

        <div class="login-brand">
            <h2>KursusKu<span>.</span></h2>
            <p>Silakan login untuk masuk ke akun Anda</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="login-label">
                    Alamat Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="login-input"
                    placeholder="Masukkan email Anda"
                    value="{{ old('email') }}"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="mb-3">
                <label for="password" class="login-label">
                    Password
                </label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="login-input"
                        placeholder="Masukkan password"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        id="togglePassword"
                    >
                        Lihat
                    </button>
                </div>
            </div>

            <div class="login-extra">
                <label>
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                    >
                    Ingat saya
                </label>

            <a href="{{ route('password.request') }}"
               class="text-decoration-none fw-semibold"
               style="color: #0b2e2b;">
                Lupa Password?
            </a>
            </div>

            <button type="submit" class="login-button">
                Login
            </button>
        </form>

        <p class="text-center mt-4 mb-0 text-muted"
           style="font-size: .8rem;">
            &copy; {{ date('Y') }} KursusKu
        </p>

    </div>
</section>

@endsection

@push('scripts')
<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    togglePassword.addEventListener('click', function () {
        const isPassword = passwordInput.type === 'password';

        passwordInput.type = isPassword ? 'text' : 'password';
        this.textContent = isPassword ? 'Sembunyikan' : 'Lihat';
    });
</script>
@endpush
