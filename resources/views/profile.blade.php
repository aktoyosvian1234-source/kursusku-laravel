
@extends('layouts.app')

@section('title', 'Profil Saya | KursusKu')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold" style="color: #0b2e2b;">
            Profil Saya
        </h2>
        <p class="text-muted">
            Selamat datang di halaman profil pengguna KursusKu.
        </p>
    </div>

    <div class="card border-0 shadow-sm rounded-4"
         style="max-width: 650px;">

        <div class="card-body p-4 p-md-5">

            <div class="text-center mb-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                     style="width: 85px; height: 85px;
                            background: #0b2e2b; color: #fbbf24;
                            font-size: 32px; font-weight: bold;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <h4 class="fw-bold mb-1">
                    {{ Auth::user()->name }}
                </h4>

                <span class="badge rounded-pill"
                      style="background: #e8f5e9; color: #0b2e2b;">
                    Pengguna KursusKu
                </span>
            </div>

            <hr>

            <div class="mb-3">
                <label class="text-muted small">Nama Lengkap</label>
                <div class="fw-semibold">
                    {{ Auth::user()->name }}
                </div>
            </div>

            <div class="mb-4">
                <label class="text-muted small">Alamat Email</label>
                <div class="fw-semibold">
                    {{ Auth::user()->email }}
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('home') }}"
                   class="btn btn-outline-success flex-grow-1">
                    Kembali ke Beranda
                </a>

                <form action="{{ route('logout') }}"
                      method="POST"
                      class="flex-grow-1">
                    @csrf
                    <button type="submit"
                            class="btn text-white w-100"
                            style="background: #0b2e2b;">
                        Logout
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection
