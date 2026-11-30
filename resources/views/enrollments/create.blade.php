
@extends('layouts.app')

@section('title', 'Pendaftaran Kursus')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card kk-card">

                <div class="kk-card-header">
                    <h1 class="h3 fw-bold mb-1">Pendaftaran Kursus</h1>
                    <p>Lengkapi data diri dan pilih kursus yang ingin diikuti.</p>
                </div>

                <div class="card-body p-4 p-md-5">

                    <form method="POST"
                          action="{{ route('enrollments.preview') }}">
                        @csrf

                        {{-- Nama peserta --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   required>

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
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required>

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Nomor HP --}}
                        <div class="mb-3">
                            <label for="phone" class="form-label">
                                Nomor HP
                            </label>

                            <input type="text"
                                   id="phone"
                                   name="phone"
                                   value="{{ old('phone') }}"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   placeholder="Contoh: 081234567890"
                                   required>

                            @error('phone')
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
                            Kirim Pendaftaran
                        </button>

                    </form>

                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection
