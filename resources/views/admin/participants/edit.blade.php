
@extends('layouts.admin')

@section('title', 'Edit Peserta | KursusKu')
@section('page-heading', 'Edit Peserta')

@section('content')

<style>
    .participant-form-header {
        background: linear-gradient(120deg, #0b2f2c, #0f766e);
        color: white;
        border-radius: 18px;
        padding: 27px 30px;
        margin-bottom: 25px;
    }

    .participant-form-header h2 {
        font-size: 23px;
        font-weight: 800;
        margin-bottom: 7px;
    }

    .participant-form-header p {
        font-size: 12px;
        color: rgba(255,255,255,.75);
        margin: 0;
    }

    .participant-form-card {
        background: white;
        border: 1px solid #e7eeeb;
        border-radius: 16px;
        padding: 25px;
    }

    .participant-form-title {
        color: #0b2f2c;
        font-size: 16px;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .participant-form-subtitle {
        color: #91a29d;
        font-size: 11px;
        margin-bottom: 22px;
    }

    .participant-form-label {
        color: #24483f;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .participant-form-control {
        border: 1px solid #dbe8e4;
        border-radius: 10px;
        padding: 11px 13px;
        font-size: 12px;
    }

    .participant-form-control:focus {
        border-color: #0f766e;
        box-shadow: 0 0 0 3px rgba(15,118,110,.10);
    }

    .participant-form-help {
        color: #91a29d;
        font-size: 10px;
        margin-top: 6px;
    }

    .participant-form-btn {
        border: none;
        border-radius: 9px;
        padding: 11px 18px;
        font-size: 11px;
        font-weight: 800;
        text-decoration: none;
        display: inline-block;
    }

    .participant-btn-save {
        background: #0f766e;
        color: white;
    }

    .participant-btn-save:hover {
        background: #0b5f58;
        color: white;
    }

    .participant-btn-back {
        background: #e8f5f1;
        color: #0f766e;
    }

    .participant-btn-back:hover {
        background: #d5eee6;
        color: #0f766e;
    }

    .participant-photo-preview {
        width: 90px;
        height: 90px;
        border-radius: 14px;
        object-fit: cover;
        background: #ccfbf1;
        border: 2px solid #d8eee8;
        margin-top: 12px;
    }

    @media(max-width:575px) {
        .participant-form-header {
            padding: 23px 20px;
        }

        .participant-form-card {
            padding: 18px;
        }
    }
</style>

<div class="participant-form-header">
    <h2>Edit Data Peserta</h2>
    <p>Perbarui informasi peserta yang tersimpan dalam sistem KursusKu.</p>
</div>

<div class="participant-form-card">

    <div class="participant-form-title">Informasi Peserta</div>
    <div class="participant-form-subtitle">
        Perbarui informasi identitas peserta di bawah ini.
    </div>

    @if($errors->any())
        <div class="alert alert-danger" style="font-size:12px;">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.participants.update', $participant->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="row g-3">

            <div class="col-md-6">
                <label class="participant-form-label">
                    Nama Lengkap <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="name"
                       class="form-control participant-form-control"
                       value="{{ old('name', $participant->name) }}"
                       maxlength="150"
                       required>
            </div>

            <div class="col-md-6">
                <label class="participant-form-label">
                    Alamat Email <span class="text-danger">*</span>
                </label>

                <input type="email"
                       name="email"
                       class="form-control participant-form-control"
                       value="{{ old('email', $participant->email) }}"
                       maxlength="150"
                       required>
            </div>

            <div class="col-md-6">
                <label class="participant-form-label">Nomor HP</label>

                <input type="text"
                       name="phone"
                       class="form-control participant-form-control"
                       value="{{ old('phone', $participant->phone) }}"
                       maxlength="20">
            </div>

            <div class="col-md-6">
                <label class="participant-form-label">Ganti Foto Peserta</label>

                <input type="file"
                       name="photo"
                       id="participantPhoto"
                       class="form-control participant-form-control"
                       accept=".jpg,.jpeg,.png,.webp">

                <div class="participant-form-help">
                    Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.
                </div>

                @if($participant->photo)
                    <img src="{{ asset('storage/' . $participant->photo) }}"
                         id="photoPreview"
                         class="participant-photo-preview"
                         alt="Foto {{ $participant->name }}">
                @else
                    <img id="photoPreview"
                         class="participant-photo-preview"
                         alt="Preview foto peserta"
                         style="display:none;">
                @endif
            </div>

        </div>

        <hr class="my-4">

        <div class="d-flex flex-wrap gap-2 justify-content-end">

            <a href="{{ route('admin.participants.show', $participant->id) }}"
               class="participant-form-btn participant-btn-back">
                Batal
            </a>

            <button type="submit"
                    class="participant-form-btn participant-btn-save">
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

<script>
    document.getElementById('participantPhoto')
        .addEventListener('change', function(event) {

            const file = event.target.files[0];
            const preview = document.getElementById('photoPreview');

            if (file) {
                preview.src = URL.createObjectURL(file);
                preview.style.display = 'block';
            }
        });
</script>

@endsection
