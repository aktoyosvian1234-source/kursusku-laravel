
@extends('layouts.admin')

@section('title', 'Tambah Enrollment | KursusKu')
@section('page-heading', 'Tambah Enrollment')

@section('content')

<style>
    .enrollment-create-page {
        padding: 25px 0 45px;
    }

    .enrollment-create-card {
        background: #ffffff;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(16, 48, 44, 0.07);
        border: 1px solid #e5ece9;
        max-width: 850px;
    }

    .enrollment-create-title {
        color: #10302c;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .enrollment-create-description {
        color: #71817c;
        font-size: 14px;
        margin-bottom: 25px;
    }

    .enrollment-form-group {
        margin-bottom: 20px;
    }

    .enrollment-form-group label {
        display: block;
        color: #24443e;
        font-weight: 600;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .enrollment-form-control {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #d7e2dd;
        border-radius: 9px;
        outline: none;
        color: #24443e;
        background: #ffffff;
        font-size: 14px;
    }

    .enrollment-form-control:focus {
        border-color: #b89542;
        box-shadow: 0 0 0 3px rgba(184, 149, 66, 0.12);
    }

    .enrollment-form-help {
        color: #87958f;
        font-size: 12px;
        margin-top: 6px;
    }

    .enrollment-error {
        color: #dc2626;
        font-size: 12px;
        margin-top: 6px;
    }

    .enrollment-alert {
        padding: 13px 16px;
        border-radius: 9px;
        margin-bottom: 20px;
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .enrollment-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 28px;
    }

    .enrollment-btn {
        display: inline-block;
        border: none;
        border-radius: 9px;
        padding: 12px 20px;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .enrollment-btn-primary {
        background: #fbbf24;
        color: #10302c;
    }

    .enrollment-btn-primary:hover {
        background: #fcd34d;
        color: #10302c;
    }

    .enrollment-btn-secondary {
        background: #e8efec;
        color: #24443e;
    }

    .enrollment-btn-secondary:hover {
        background: #dce7e2;
        color: #24443e;
    }

    @media (max-width: 600px) {
        .enrollment-create-card {
            padding: 20px;
        }

        .enrollment-form-actions {
            flex-direction: column;
        }

        .enrollment-btn {
            text-align: center;
        }
    }
</style>

<div class="enrollment-create-page">
    <div class="enrollment-create-card">

        <h2 class="enrollment-create-title">
            Form Tambah Enrollment
        </h2>

        <p class="enrollment-create-description">
            Masukkan data peserta dan pilih kursus yang masih dibuka.
        </p>

        @if ($errors->any())
            <div class="enrollment-alert">
                <strong>Terjadi kesalahan:</strong>
                <ul style="margin: 8px 0 0 18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.enrollments.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="enrollment-form-group">
                <label for="name">Nama Lengkap Peserta</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="enrollment-form-control"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap peserta"
                    required
                >
                @error('name')
                    <div class="enrollment-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="enrollment-form-group">
                <label for="email">Email Peserta</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="enrollment-form-control"
                    value="{{ old('email') }}"
                    placeholder="contoh@email.com"
                    required
                >
                <div class="enrollment-form-help">
                    Jika email sudah terdaftar sebagai akun pengguna,
                    data enrollment akan dihubungkan dengan akun tersebut.
                </div>
                @error('email')
                    <div class="enrollment-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="enrollment-form-group">
                <label for="phone">Nomor Telepon</label>
                <input
                    type="text"
                    id="phone"
                    name="phone"
                    class="enrollment-form-control"
                    value="{{ old('phone') }}"
                    placeholder="Masukkan nomor telepon"
                    required
                >
                @error('phone')
                    <div class="enrollment-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="enrollment-form-group">
                <label for="course_id">Pilih Kursus</label>
                <select
                    id="course_id"
                    name="course_id"
                    class="enrollment-form-control"
                    required
                >
                    <option value="">-- Pilih Kursus --</option>

                    @forelse ($courses as $course)
                        <option
                            value="{{ $course->id }}"
                            {{ old('course_id') == $course->id ? 'selected' : '' }}
                        >
                            {{ $course->code }} - {{ $course->name }}
                        </option>
                    @empty
                        <option value="" disabled>
                            Belum ada kursus yang dibuka
                        </option>
                    @endforelse
                </select>

                @error('course_id')
                    <div class="enrollment-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="enrollment-form-group">
                <label for="photo">Foto Peserta (Opsional)</label>
                <input
                    type="file"
                    id="photo"
                    name="photo"
                    class="enrollment-form-control"
                    accept=".jpg,.jpeg,.png"
                >
                <div class="enrollment-form-help">
                    Format JPG, JPEG, atau PNG. Maksimal ukuran 2 MB.
                </div>
                @error('photo')
                    <div class="enrollment-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="enrollment-form-actions">
                <button type="submit" class="enrollment-btn enrollment-btn-primary">
                    Simpan Enrollment
                </button>

                <a href="{{ route('admin.enrollments.index') }}"
                   class="enrollment-btn enrollment-btn-secondary">
                    Kembali
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
