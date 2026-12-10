
@extends('layouts.admin')

@section('title', 'Edit Pendaftaran | KursusKu')
@section('page-heading', 'Edit Pendaftaran')

@section('content')

<style>
    .enrollment-edit-page {
        padding: 10px 0 30px;
    }

    .enrollment-edit-header {
        background: linear-gradient(120deg, #10302c, #176b60);
        color: white;
        padding: 25px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .enrollment-edit-header h3 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .enrollment-edit-header p {
        margin-bottom: 0;
        color: rgba(255,255,255,.8);
    }

    .enrollment-edit-card {
        background: white;
        border: 1px solid #e5ece9;
        border-radius: 15px;
        padding: 25px;
        box-shadow: 0 5px 18px rgba(0,0,0,.04);
        max-width: 750px;
    }

    .enrollment-edit-label {
        font-weight: 700;
        color: #24443d;
        margin-bottom: 8px;
    }

    .enrollment-edit-control {
        border: 1px solid #dce7e2;
        border-radius: 9px;
        padding: 11px 13px;
    }

    .enrollment-edit-control:focus {
        border-color: #176b60;
        box-shadow: 0 0 0 3px rgba(23,107,96,.1);
    }

    .enrollment-edit-info {
        background: #f2f7f5;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 22px;
    }

    .enrollment-edit-info p {
        margin-bottom: 8px;
        color: #36564e;
    }

    .enrollment-edit-info p:last-child {
        margin-bottom: 0;
    }

    .enrollment-edit-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 25px;
    }

    .enrollment-edit-btn {
        border: none;
        border-radius: 9px;
        padding: 11px 18px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
    }

    .enrollment-edit-save {
        background: #176b60;
        color: white;
    }

    .enrollment-edit-save:hover {
        background: #103f38;
        color: white;
    }

    .enrollment-edit-back {
        background: #e8efec;
        color: #24443d;
    }

    .enrollment-edit-back:hover {
        background: #dce7e2;
        color: #24443d;
    }

    @media (max-width: 520px) {
        .enrollment-edit-header {
            padding: 20px;
        }

        .enrollment-edit-card {
            padding: 17px;
        }

        .enrollment-edit-actions {
            flex-direction: column;
        }

        .enrollment-edit-btn {
            width: 100%;
            text-align: center;
        }
    }
</style>

<div class="enrollment-edit-page">

    <div class="enrollment-edit-header">
        <h3>Edit Pendaftaran Kursus</h3>
        <p>
            Perbarui status pendaftaran peserta pada sistem KursusKu.
        </p>
    </div>

    <div class="enrollment-edit-card">

        <div class="enrollment-edit-info">

            <p>
                <strong>Nama Peserta:</strong>
                {{ $enrollment->participant->name ?? '-' }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $enrollment->participant->email ?? '-' }}
            </p>

            <p>
                <strong>Nomor Telepon:</strong>
                {{ $enrollment->participant->phone ?? '-' }}
            </p>

            <p>
                <strong>Kursus:</strong>
                {{ $enrollment->course->name ?? '-' }}
            </p>

            <p>
                <strong>Tanggal Pendaftaran:</strong>
                {{ $enrollment->enrolled_at
                    ? \Carbon\Carbon::parse($enrollment->enrolled_at)->format('d-m-Y')
                    : '-' }}
            </p>

        </div>

        <form action="{{ route('admin.enrollments.update', $enrollment->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label for="status" class="form-label enrollment-edit-label">
                    Status Pendaftaran
                </label>

                <select name="status"
                        id="status"
                        class="form-select enrollment-edit-control @error('status') is-invalid @enderror"
                        required>

                    <option value="pending"
                        {{ old('status', $enrollment->status) === 'pending' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="confirmed"
                        {{ old('status', $enrollment->status) === 'confirmed' ? 'selected' : '' }}>
                        Dikonfirmasi
                    </option>

                    <option value="cancelled"
                        {{ old('status', $enrollment->status) === 'cancelled' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>

                </select>

                @error('status')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="enrollment-edit-actions">

                <button type="submit"
                        class="enrollment-edit-btn enrollment-edit-save">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.enrollments.index') }}"
                   class="enrollment-edit-btn enrollment-edit-back">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
