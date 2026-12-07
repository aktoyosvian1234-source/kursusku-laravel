
@extends('layouts.app')

@section('title', 'Login | KursusKu')

@push('styles')
<style>
    .login-page {
        min-height: 82vh;
        padding: 55px 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        background:
            radial-gradient(circle at top left, rgba(15, 118, 110, .08), transparent 35%),
            #f4f8f7;
    }

    .login-wrapper {
        width: 100%;
        max-width: 1050px;
        display: grid;
        grid-template-columns: 1fr 1fr;
        background: #fff;
        border-radius: 25px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(11, 46, 43, .12);
    }

    .login-intro {
        position: relative;
        overflow: hidden;
        padding: 55px 45px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        color: #fff;
        background: linear-gradient(145deg, #0b2e2b, #10574d);
    }

    .login-intro::before,
    .login-intro::after {
        content: "";
        position: absolute;
        border: 1px solid rgba(251, 191, 36, .18);
        border-radius: 50%;
    }

    .login-intro::before {
        width: 320px;
        height: 320px;
        right: -150px;
        top: -130px;
    }

    .login-intro::after {
        width: 230px;
        height: 230px;
        right: -100px;
        top: -80px;
    }

    .intro-content {
        position: relative;
        z-index: 1;
    }

    .intro-brand {
        color: #fff;
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: -1px;
        margin-bottom: 45px;
    }

    .intro-brand span {
        color: #fbbf24;
    }

    .intro-label {
        display: inline-block;
        padding: 7px 14px;
        margin-bottom: 20px;
        border: 1px solid rgba(251, 191, 36, .4);
        border-radius: 30px;
        color: #fbbf24;
        font-size: .75rem;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .intro-title {
        font-size: 2.15rem;
        line-height: 1.3;
        font-weight: 800;
        margin-bottom: 18px;
    }

    .intro-description {
        color: rgba(255, 255, 255, .76);
        font-size: .95rem;
        line-height: 1.8;
        max-width: 390px;
    }

    .intro-features {
        display: grid;
        gap: 17px;
        margin-top: 35px;
    }

    .intro-feature {
        display: flex;
        align-items: center;
        gap: 13px;
        color: rgba(255, 255, 255, .9);
        font-size: .88rem;
    }

    .feature-icon {
        width: 35px;
        height: 35px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: rgba(251, 191, 36, .13);
        color: #fbbf24;
        font-weight: 800;
    }

    .login-form-side {
        padding: 55px 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-heading {
        margin-bottom: 30px;
    }

    .login-heading h2 {
        color: #0b2e2b;
        font-size: 1.8rem;
        font-weight: 800;
        margin-bottom: 9px;
    }

    .login-heading p {
        color: #718096;
        font-size: .9rem;
        margin: 0;
    }

    .login-label {
        display: block;
        color: #263b38;
        font-size: .86rem;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .login-input {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #dce5e2;
        border-radius: 11px;
        outline: none;
        background: #fbfdfc;
        color: #263b38;
        font-size: .9rem;
        transition: .2s ease;
    }

    .login-input:focus {
        border-color: #0f766e;
        background: #fff;
        box-shadow: 0 0 0 4px rgba(15, 118, 110, .09);
    }

    .password-wrapper {
        position: relative;
    }

    .password-wrapper .login-input {
        padding-right: 100px;
    }

    .toggle-password {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        border: none;
        background: transparent;
        color: #0f766e;
        font-size: .8rem;
        font-weight: 800;
        cursor: pointer;
    }

    .login-options {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
        font-size: .82rem;
    }

    .remember-label {
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
    }

    .remember-label input {
        accent-color: #0f766e;
    }

    .forgot-link {
        color: #0f766e;
        font-weight: 800;
        text-decoration: none;
    }

    .forgot-link:hover {
        color: #0b2e2b;
        text-decoration: underline;
    }

    .login-button {
        width: 100%;
        border: none;
        border-radius: 11px;
        padding: 14px;
        margin-top: 27px;
        background: linear-gradient(135deg, #0b2e2b, #12685b);
        color: #fff;
        font-size: .95rem;
        font-weight: 800;
        box-shadow: 0 7px 18px rgba(11, 46, 43, .16);
        transition: .2s ease;
        cursor: pointer;
    }

    .login-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 22px rgba(11, 46, 43, .22);
    }

    .login-error {
        padding: 12px 15px;
        margin-bottom: 22px;
        border-radius: 10px;
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #be123c;
        font-size: .84rem;
    }

    .login-footer {
        margin-top: 35px;
        padding-top: 20px;
        border-top: 1px solid #edf1ef;
        color: #94a3a0;
        text-align: center;
        font-size: .78rem;
    }

    @media (max-width: 768px) {
        .login-page {
            padding: 30px 15px;
        }

        .login-wrapper {
            max-width: 480px;
            grid-template-columns: 1fr;
        }

        .login-intro {
            padding: 30px;
        }

        .intro-brand {
            margin-bottom: 25px;
            font-size: 1.7rem;
        }

        .intro-title {
            font-size: 1.65rem;
        }

        .intro-description {
            font-size: .85rem;
        }

        .intro-features {
            display: none;
        }

        .login-form-side {
            padding: 35px 28px;
        }
    }

    @media (max-width: 400px) {
        .login-options {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')

<section class="login-page">
    <div class="login-wrapper">

        <div class="login-intro">
            <div class="intro-content">

                <div class="intro-brand">
                    KursusKu<span>.</span>
                </div>

                <span class="intro-label">Platform Pembelajaran</span>

                <h1 class="intro-title">
                    Tingkatkan Kemampuan,
                    Raih Masa Depan.
                </h1>

                <p class="intro-description">
                    Selamat datang di KursusKu. Platform pembelajaran
                    yang membantu Anda mengembangkan keterampilan
                    dan memperluas pengetahuan melalui berbagai
                    program kursus.
                </p>

                <div class="intro-features">
                    <div class="intro-feature">
                        <span class="feature-icon">✓</span>
                        <span>Akses informasi kursus dengan mudah</span>
                    </div>

                    <div class="intro-feature">
                        <span class="feature-icon">✓</span>
                        <span>Kelola pendaftaran secara praktis</span>
                    </div>

                    <div class="intro-feature">
                        <span class="feature-icon">✓</span>
                        <span>Pantau aktivitas belajar Anda</span>
                    </div>
                </div>

            </div>
        </div>

        <div class="login-form-side">

            <div class="login-heading">
                <h2>Selamat Datang!</h2>
                <p>Silakan masuk menggunakan akun KursusKu Anda.</p>
            </div>

            @if ($errors->any())
                <div class="login-error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label for="email" class="login-label">
                        Alamat Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="login-input"
                        placeholder="nama@email.com"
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
                            placeholder="Masukkan password Anda"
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

                <div class="login-options">
                    <label class="remember-label">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >
                        Ingat saya
                    </label>

                    <a
                        href="{{ route('password.request') }}"
                        class="forgot-link"
                    >
                        Lupa Password?
                    </a>
                </div>

                <button type="submit" class="login-button">
                    Masuk ke Akun
                </button>
            </form>

            <div class="login-footer">
                &copy; {{ date('Y') }} KursusKu. Semua hak dilindungi.
            </div>

        </div>

    </div>
</section>

@endsection

@push('scripts')
<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');

    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';
            this.textContent = isPassword ? 'Sembunyikan' : 'Lihat';
        });
    }
</script>
@endpush
