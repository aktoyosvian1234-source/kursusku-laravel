@extends('layouts.app')

@section('title', 'Pendaftaran Kursus')

@section('content')

@php
    $loggedIn = auth()->check();
    $participant = $loggedIn ? auth()->user()->participant : null;
@endphp

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card kk-card">

                <div class="kk-card-header">
                    <h1 class="h3 fw-bold mb-1">Pendaftaran Kursus</h1>

                    <p>
                        @if ($loggedIn)
                            Pilih kursus tambahan untuk akun Anda.
                        @else
                            Lengkapi data diri dan buat akun untuk mengikuti kursus.
                        @endif
                    </p>
                </div>

                <div class="card-body p-4 p-md-5">

                    @if ($loggedIn)
                        <div class="alert alert-info">
                            Anda login sebagai
                            <strong>{{ auth()->user()->name }}</strong>.
                            Silakan pilih kursus yang ingin diikuti.
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('enrollments.preview') }}"
                          enctype="multipart/form-data">
                        @csrf

                        {{-- Nama peserta --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ $loggedIn ? auth()->user()->name : old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   {{ $loggedIn ? 'readonly' : 'required' }}>

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Email peserta --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Email
                            </label>

                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ $loggedIn ? auth()->user()->email : old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   {{ $loggedIn ? 'readonly' : 'required' }}>

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Password hanya untuk peserta baru --}}
                        @guest
                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    Buat Password
                                </label>

                                <input type="password"
                                       id="password"
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Minimal 8 karakter"
                                       required>

                                @error('password')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">
                                    Konfirmasi Password
                                </label>

                                <input type="password"
                                       id="password_confirmation"
                                       name="password_confirmation"
                                       class="form-control"
                                       placeholder="Masukkan ulang password"
                                       required>
                            </div>
                        @endguest

                        {{-- Nomor HP --}}
                        <div class="mb-3">
                            <label for="phone" class="form-label">
                                Nomor HP
                            </label>

                            <input type="text"
                                   id="phone"
                                   name="phone"
                                   value="{{ old('phone', $participant?->phone) }}"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   placeholder="Contoh: 081234567890"
                                   required>

                            @error('phone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Foto peserta --}}
                        <div class="mb-3">
                            <label for="photo" class="form-label">
                                Foto Peserta
                            </label>

                            <input type="file"
                                   id="photo"
                                   name="photo"
                                   accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                   class="form-control @error('photo') is-invalid @enderror">

                            <small class="text-muted">
                                Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                            </small>

                            @error('photo')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Pilihan kursus --}}
                        <div class="mb-3">
                            <label for="course_id" class="form-label">
                                Pilih Kursus
                            </label>

                            <select id="course_id"
                                    name="course_id"
                                    class="form-select @error('course_id') is-invalid @enderror"
                                    required>

                                <option value="">-- Pilih Kursus --</option>

                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}"
                                        @selected(old('course_id') == $course->id)>
                                        {{ $course->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('course_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Informasi ketersediaan kursi --}}
                        <div id="availability"
                             class="alert alert-secondary kk-availability">
                            Pilih kursus untuk melihat sisa kursi.
                        </div>

                        {{-- Pesan kesalahan --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>Pendaftaran belum berhasil.</strong>
                                Periksa kembali data yang kamu masukkan.
                            </div>
                        @endif

                        <button class="btn btn-kk" type="submit">
                            @if ($loggedIn)
                                Daftar Kursus
                            @else
                                Daftar dan Buat Akun
                            @endif
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection
