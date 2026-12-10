
@extends('layouts.app')

@section('title', 'Edit ' . $course->code . ' | KursusKu')

@push('styles')
    @include('courses._theme')
    @include('courses._form')

    <style>
        .kc-edit-intro {
            max-width: 850px;
        }

        .kc-edit-intro strong {
            color: #fbbf24;
        }

        .kc-saved-name {
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: -.3px;
            margin: .8rem 0 1.1rem;
            word-break: break-word;
            color: #fff;
            line-height: 1.5;
        }

        .kc-tip {
            font-size: .83rem;
            color: var(--kc-muted);
            margin: 0;
            padding-left: 1.1rem;
            line-height: 1.7;
        }

        .kc-tip li {
            margin-bottom: .55rem;
        }

        .kc-tip li:last-child {
            margin-bottom: 0;
        }

        .kc-edit-section {
            margin-bottom: 1.25rem;
        }

        .kc-edit-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .kc-edit-actions > div:last-child {
            display: flex;
            gap: .65rem;
            flex-wrap: wrap;
        }

        .kc-edit-sticky {
            position: sticky;
            top: 100px;
        }

        .kc-saved-code {
            display: inline-flex;
            align-items: center;
            padding: .45rem .8rem;
            border-radius: 8px;
            background: #fbbf24;
            color: #0b2e2b;
            font-size: .8rem;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .kc-saved-facts {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .kc-saved-facts > div {
            min-width: 0;
            padding: 12px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 11px;
            background: rgba(255,255,255,.08);
        }

        .kc-saved-facts small {
            display: block;
            margin-bottom: 5px;
            color: rgba(255,255,255,.7);
            font-size: .75rem;
            font-weight: 600;
        }

        .kc-saved-facts strong {
            display: block;
            color: #fff;
            font-size: .9rem;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kc-saved-facts strong.yellow {
            color: #fbbf24;
        }

        .kc-edit-note {
            display: flex;
            align-items: flex-start;
            gap: .7rem;
            margin-bottom: 1rem;
            padding: .9rem 1rem;
            border: 1px solid #dcece6;
            border-radius: 11px;
            background: #f1f8f5;
            color: #31584c;
            font-size: .82rem;
            line-height: 1.6;
        }

        .kc-edit-note:last-child {
            margin-bottom: 0;
        }

        .kc-edit-note strong {
            color: #123f34;
        }

        .kc-edit-error {
            padding: 1.15rem 1.25rem;
            border: 1px solid #f3c4c4;
            border-left: 4px solid #dc2626;
            border-radius: 12px;
            background: #fff7f7;
            color: #842029;
        }

        .kc-edit-error ul {
            padding-left: 1.2rem;
        }

        .kc-edit-error li {
            margin-top: .25rem;
        }

        .kc-edit-actions .kc-btn {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        #submitBtn:disabled {
            opacity: .75;
            cursor: not-allowed;
        }

        /* =====================================
           FOTO DAN LOGO KURSUS
        ===================================== */

        .kc-media-section {
            margin-top: 1.25rem;
        }

        .kc-media-card {
            height: 100%;
            padding: 1rem;
            border: 1px solid #dce8e3;
            border-radius: 13px;
            background: #f9fcfa;
        }

        .kc-media-preview {
            width: 100%;
            height: 190px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 1rem;
            border: 1px dashed #b8cec3;
            border-radius: 11px;
            background: #edf5f0;
        }

        .kc-media-preview.logo-preview {
            height: 190px;
        }

        .kc-media-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            padding: 10px;
        }

        .kc-media-preview.photo-preview img {
            object-fit: cover;
            padding: 0;
        }

        .kc-media-placeholder {
            color: #789287;
            font-size: .85rem;
            text-align: center;
            padding: 1rem;
        }

        .kc-media-placeholder span {
            display: block;
            font-size: 2rem;
            margin-bottom: .5rem;
        }

        .kc-media-title {
            color: #174c3d;
            font-weight: 800;
            margin-bottom: .35rem;
        }

        .kc-media-description {
            color: #71847b;
            font-size: .78rem;
            line-height: 1.5;
            margin-bottom: .9rem;
        }

        .kc-media-input {
            width: 100%;
            padding: .65rem;
            border: 1px solid #d5e3dc;
            border-radius: 9px;
            background: #fff;
            font-size: .83rem;
        }

        .kc-media-input:focus {
            outline: none;
            border-color: #176b60;
            box-shadow: 0 0 0 3px rgba(23,107,96,.1);
        }

        .kc-media-current {
            display: block;
            color: #547466;
            font-size: .75rem;
            margin-top: .65rem;
            line-height: 1.6;
        }

        @media (max-width: 991.98px) {
            .kc-edit-sticky {
                position: static;
            }
        }

        @media (max-width: 575.98px) {
            .kc-edit-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .kc-edit-actions > div:last-child {
                display: grid;
                grid-template-columns: 1fr 1.5fr;
            }

            .kc-edit-actions .kc-btn {
                width: 100%;
                padding-left: .65rem;
                padding-right: .65rem;
                font-size: .85rem;
            }

            .kc-saved-facts {
                gap: 8px;
            }

            .kc-saved-facts > div {
                padding: 10px;
            }

            .kc-media-preview {
                height: 170px;
            }
        }
    </style>
@endpush

@section('content')

<div class="kc-page">

    {{-- HERO --}}
    <section class="kc-hero kc-hero-sm">
        <div class="container">

            <div class="kc-crumb">
                <a href="{{ route('courses.index') }}">Kursus</a>
                &nbsp;/&nbsp;
                <a href="{{ route('courses.show', $course) }}">{{ $course->code }}</a>
                &nbsp;/&nbsp;
                Edit
            </div>

            <div class="kc-edit-intro">
                <div class="kc-eyebrow">Ubah Data Kursus</div>

                <h1 class="kc-title mt-3 mb-3">
                    Edit <mark>Kursus</mark>
                </h1>

                <p class="kc-lead mb-0">
                    Anda sedang mengubah
                    <strong>{{ $course->code }}</strong>.
                    Semua field sudah terisi berdasarkan data database.
                    Ubah informasi yang diperlukan, kemudian simpan perubahan.
                </p>
            </div>

        </div>
    </section>

    {{-- FORM EDIT --}}
    <section class="kc-body">
        <div class="container">

            {{-- RINGKASAN ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="kc-edit-error mb-4">

                    <div class="fw-bold mb-2">
                        Terdapat {{ $errors->count() }} kesalahan.
                        Perubahan belum dapat disimpan.
                    </div>

                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <form method="POST"
                  action="{{ route('courses.update', $course) }}"
                  id="courseForm"
                  enctype="multipart/form-data"
                  novalidate>

                @csrf
                @method('PUT')

                <div class="row g-4">

                    {{-- KOLOM FORM --}}
                    <div class="col-lg-8">

                        {{-- 1. INFORMASI DASAR --}}
                        <section class="kc-card kc-card-top kc-section kc-edit-section">

                            <div class="kc-head">
                                <div class="kc-num">1</div>

                                <div>
                                    <h2>Informasi Dasar</h2>
                                    <p>Identitas kursus yang ditampilkan di daftar kursus.</p>
                                </div>
                            </div>

                            <div class="row g-3">

                                <div class="col-md-4">
                                    <label class="form-label" for="code">
                                        Kode Kursus<span class="req">*</span>
                                    </label>

                                    <input type="text"
                                           class="form-control @error('code') is-invalid @enderror"
                                           id="code"
                                           name="code"
                                           value="{{ old('code', $course->code) }}"
                                           required
                                           maxlength="20"
                                           autocomplete="off">

                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="kc-hint">
                                            Kode lama tetap boleh digunakan.
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label" for="name">
                                        Nama Kursus<span class="req">*</span>
                                    </label>

                                    <input type="text"
                                           class="form-control @error('name') is-invalid @enderror"
                                           id="name"
                                           name="name"
                                           value="{{ old('name', $course->name) }}"
                                           required
                                           maxlength="120"
                                           autocomplete="off">

                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-end">
                                        <label class="form-label" for="description">
                                            Deskripsi
                                        </label>

                                        <span class="kc-hint mb-2">
                                            <span id="descCount">0</span>/2000
                                            &middot; opsional
                                        </span>
                                    </div>

                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                              id="description"
                                              name="description"
                                              rows="4"
                                              maxlength="2000">{{ old('description', $course->description) }}</textarea>

                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>
                        </section>

                        {{-- 2. BIAYA DAN KAPASITAS --}}
                        <section class="kc-card kc-card-top kc-section kc-edit-section">

                            <div class="kc-head">
                                <div class="kc-num">2</div>

                                <div>
                                    <h2>Biaya &amp; Kapasitas</h2>
                                    <p>Biaya pendaftaran dan jumlah peserta maksimal.</p>
                                </div>
                            </div>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label" for="fee">
                                        Biaya Kursus<span class="req">*</span>
                                    </label>

                                    <div class="input-group has-validation">
                                        <span class="input-group-text">Rp</span>

                                        <input type="number"
                                               class="form-control @error('fee') is-invalid @enderror"
                                               id="fee"
                                               name="fee"
                                               value="{{ old('fee', $course->fee) }}"
                                               min="0"
                                               step="1"
                                               required>

                                        @error('fee')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="kc-hint">
                                        Terbaca:
                                        <strong id="feeText">Rp 0</strong>
                                    </div>

                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="quota">
                                        Kuota Peserta<span class="req">*</span>
                                    </label>

                                    <div class="kc-stepper">
                                        <button type="button"
                                                data-step="-5"
                                                aria-label="Kurangi 5">
                                            &minus;
                                        </button>

                                        <input type="number"
                                               class="form-control @error('quota') is-invalid @enderror"
                                               id="quota"
                                               name="quota"
                                               value="{{ old('quota', $course->quota) }}"
                                               min="1"
                                               max="500"
                                               required>

                                        <button type="button"
                                                data-step="5"
                                                aria-label="Tambah 5">
                                            +
                                        </button>
                                    </div>

                                    @error('quota')
                                        <div class="text-danger small fw-semibold mt-1">
                                            {{ $message }}
                                        </div>
                                    @else
                                        <div class="kc-hint">
                                            Antara 1 sampai 500 peserta.
                                        </div>
                                    @enderror
                                </div>

                            </div>
                        </section>

                        {{-- 3. JADWAL DAN PUBLIKASI --}}
                        <section class="kc-card kc-card-top kc-section kc-edit-section">

                            <div class="kc-head">
                                <div class="kc-num">3</div>

                                <div>
                                    <h2>Jadwal &amp; Publikasi</h2>
                                    <p>Tanggal mulai dan status pendaftaran kursus.</p>
                                </div>
                            </div>

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label" for="start_date">
                                        Tanggal Mulai<span class="req">*</span>
                                    </label>

                                    <input type="date"
                                           class="form-control @error('start_date') is-invalid @enderror"
                                           id="start_date"
                                           name="start_date"
                                           value="{{ old('start_date', $course->start_date?->format('Y-m-d')) }}"
                                           required>

                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <div class="mt-4">

                                <label class="form-label d-block">
                                    Status Pendaftaran<span class="req">*</span>
                                </label>

                                @php
                                    $statusNow = old('status', $course->status);

                                    $statusOptions = [
                                        'draft' => [
                                            'Draft',
                                            'Belum dibuka untuk peserta.'
                                        ],
                                        'open' => [
                                            'Open',
                                            'Pendaftaran sedang dibuka.'
                                        ],
                                        'closed' => [
                                            'Closed',
                                            'Pendaftaran sudah ditutup.'
                                        ],
                                    ];
                                @endphp

                                <div class="row g-3">

                                    @foreach ($statusOptions as $value => [$label, $desc])

                                        <div class="col-md-4">

                                            <input type="radio"
                                                   class="btn-check"
                                                   name="status"
                                                   id="status_{{ $value }}"
                                                   value="{{ $value }}"
                                                   @checked($statusNow === $value)
                                                   required>

                                            <label class="kc-status-opt"
                                                   for="status_{{ $value }}">

                                                <div class="t">
                                                    <span class="kc-dot {{ $value }}"></span>
                                                    {{ $label }}
                                                </div>

                                                <div class="d">
                                                    {{ $desc }}
                                                </div>

                                            </label>

                                        </div>

                                    @endforeach

                                </div>

                                @error('status')
                                    <div class="text-danger small fw-semibold mt-2">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>
                        </section>

                        {{-- 4. FOTO DAN LOGO KURSUS --}}
                        <section class="kc-card kc-card-top kc-section kc-edit-section kc-media-section">

                            <div class="kc-head">
                                <div class="kc-num">4</div>

                                <div>
                                    <h2>Foto &amp; Logo Kursus</h2>
                                    <p>Kelola gambar sampul dan identitas visual kursus.</p>
                                </div>
                            </div>

                            <div class="row g-4">

                                {{-- FOTO KURSUS --}}
                                <div class="col-md-6">
                                    <div class="kc-media-card">

                                        <div class="kc-media-title">
                                            Foto Kursus
                                        </div>

                                        <div class="kc-media-description">
                                            Foto utama yang dapat digunakan sebagai gambar sampul kursus.
                                        </div>

                                        <div class="kc-media-preview photo-preview">

                                            @if ($course->image)
                                                <img
                                                    id="imagePreview"
                                                    src="{{ asset('storage/' . $course->image) }}"
                                                    alt="Foto {{ $course->name }}">
                                            @else
                                                <div class="kc-media-placeholder" id="imagePlaceholder">
                                                    <span>🖼️</span>
                                                    Belum ada foto kursus.
                                                </div>

                                                <img
                                                    id="imagePreview"
                                                    src=""
                                                    alt="Pratinjau foto kursus"
                                                    style="display:none;">
                                            @endif

                                        </div>

                                        <label for="image" class="form-label fw-bold">
                                            Pilih Foto Baru
                                        </label>

                                        <input
                                            type="file"
                                            id="image"
                                            name="image"
                                            class="kc-media-input @error('image') is-invalid @enderror"
                                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                                        @error('image')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                        <small class="kc-media-current">
                                            Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                                            Foto lama tetap digunakan jika tidak memilih foto baru.
                                        </small>

                                    </div>
                                </div>

                                {{-- LOGO KURSUS --}}
                                <div class="col-md-6">
                                    <div class="kc-media-card">

                                        <div class="kc-media-title">
                                            Logo Kursus
                                        </div>

                                        <div class="kc-media-description">
                                            Logo khusus sebagai identitas visual masing-masing kursus.
                                        </div>

                                        <div class="kc-media-preview logo-preview">

                                            @if ($course->logo)
                                                <img
                                                    id="logoPreview"
                                                    src="{{ asset('storage/' . $course->logo) }}"
                                                    alt="Logo {{ $course->name }}">
                                            @else
                                                <div class="kc-media-placeholder" id="logoPlaceholder">
                                                    <span>🏷️</span>
                                                    Belum ada logo kursus.
                                                </div>

                                                <img
                                                    id="logoPreview"
                                                    src=""
                                                    alt="Pratinjau logo kursus"
                                                    style="display:none;">
                                            @endif

                                        </div>

                                        <label for="logo" class="form-label fw-bold">
                                            Pilih Logo Baru
                                        </label>

                                        <input
                                            type="file"
                                            id="logo"
                                            name="logo"
                                            class="kc-media-input @error('logo') is-invalid @enderror"
                                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                                        @error('logo')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                        <small class="kc-media-current">
                                            Format JPG, JPEG, PNG, WEBP. Maksimal 1 MB.
                                            Logo lama tetap digunakan jika tidak memilih logo baru.
                                        </small>

                                    </div>
                                </div>

                            </div>

                        </section>

                        {{-- TOMBOL AKSI --}}
                        <div class="kc-card kc-actions">

                            <div class="kc-edit-actions">

                                <div class="small text-muted">
                                    <span class="text-danger fw-bold">*</span>
                                    Wajib diisi
                                </div>

                                <div>
                                    <a class="kc-btn kc-btn-outline"
                                       href="{{ route('courses.show', $course) }}">
                                        Batal
                                    </a>

                                    <button class="kc-btn kc-btn-yellow"
                                            type="submit"
                                            id="submitBtn">
                                        Simpan Perubahan
                                    </button>
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- KOLOM SAMPING --}}
                    <div class="col-lg-4">

                        <div class="kc-edit-sticky">

                            {{-- DATA TERSIMPAN --}}
                            <div class="kc-panel mb-4">

                                <div class="kc-panel-label">
                                    Data Tersimpan Saat Ini
                                </div>

                                <span class="kc-saved-code">
                                    {{ $course->code }}
                                </span>

                                <div class="kc-saved-name">
                                    {{ $course->name }}
                                </div>

                                <div class="kc-saved-facts">

                                    <div>
                                        <small>Biaya</small>
                                        <strong class="yellow">
                                            @if ($course->fee > 0)
                                                Rp {{ number_format($course->fee, 0, ',', '.') }}
                                            @else
                                                Gratis
                                            @endif
                                        </strong>
                                    </div>

                                    <div>
                                        <small>Kuota</small>
                                        <strong>{{ $course->quota }} peserta</strong>
                                    </div>

                                    <div>
                                        <small>Tanggal Mulai</small>
                                        <strong>
                                            {{ $course->start_date?->format('d/m/Y') ?? '-' }}
                                        </strong>
                                    </div>

                                    <div>
                                        <small>Status</small>
                                        <strong>{{ ucfirst($course->status) }}</strong>
                                    </div>

                                </div>

                            </div>

                            {{-- CATATAN EDIT --}}
                            <div class="kc-card kc-card-top p-4">

                                <div class="fw-bold mb-3">
                                    Catatan Saat Mengedit
                                </div>

                                <div class="kc-edit-note">
                                    <span aria-hidden="true">&#9432;</span>
                                    <div>
                                        Kode kursus lama tetap boleh digunakan
                                        selama tidak digunakan kursus lain.
                                    </div>
                                </div>

                                <div class="kc-edit-note">
                                    <span aria-hidden="true">&#9432;</span>
                                    <div>
                                        Jika validasi gagal, isian terakhir Anda
                                        akan dipertahankan. File gambar perlu dipilih kembali
                                        jika validasi gagal.
                                    </div>
                                </div>

                                <div class="kc-edit-note">
                                    <span aria-hidden="true">&#9432;</span>
                                    <div>
                                        Perubahan baru tersimpan setelah Anda
                                        menekan tombol
                                        <strong>Simpan Perubahan</strong>.
                                    </div>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>
            </form>
        </div>
    </section>

</div>
@endsection

@push('scripts')
<script>
    (function () {
        const get = id => document.getElementById(id);

        const code = get('code');
        const fee = get('fee');
        const feeText = get('feeText');
        const quota = get('quota');
        const description = get('description');
        const descCount = get('descCount');
        const form = get('courseForm');
        const submitBtn = get('submitBtn');

        if (!form) return;

        function formatRupiah(value) {
            const number = parseInt(value, 10) || 0;

            return 'Rp ' + number.toLocaleString('id-ID');
        }

        function updateDisplay() {
            if (fee && feeText) {
                feeText.textContent = formatRupiah(fee.value);
            }

            if (description && descCount) {
                descCount.textContent = description.value.length;
            }
        }

        // Kode kursus otomatis menjadi huruf besar.
        if (code) {
            code.addEventListener('input', function () {
                const position = this.selectionStart;

                this.value = this.value.toUpperCase();

                this.setSelectionRange(position, position);
            });
        }

        // Pengatur kuota peserta.
        document.querySelectorAll('.kc-stepper [data-step]').forEach(button => {
            button.addEventListener('click', function () {
                if (!quota) return;

                const step = parseInt(this.dataset.step, 10);
                const current = parseInt(quota.value, 10) || 0;

                const next = current + step;

                quota.value = Math.min(500, Math.max(1, next));
            });
        });

        // Perbarui tampilan biaya dan jumlah karakter.
        if (fee) {
            fee.addEventListener('input', updateDisplay);
        }

        if (description) {
            description.addEventListener('input', updateDisplay);
        }

        // =====================================
        // PRATINJAU FOTO DAN LOGO KURSUS
        // =====================================

        function setupImagePreview(inputId, previewId, placeholderId) {
            const input = get(inputId);
            const preview = get(previewId);
            const placeholder = get(placeholderId);

            if (!input || !preview) return;

            let currentPreviewUrl = null;

            input.addEventListener('change', function () {
                const file = this.files[0];

                if (!file) return;

                const allowedTypes = [
                    'image/jpeg',
                    'image/png',
                    'image/webp'
                ];

                if (!allowedTypes.includes(file.type)) {
                    alert('Format gambar harus JPG, JPEG, PNG, atau WEBP.');
                    this.value = '';
                    return;
                }

                const maxSize = inputId === 'image'
                    ? 2 * 1024 * 1024
                    : 1 * 1024 * 1024;

                if (file.size > maxSize) {
                    alert(
                        inputId === 'image'
                            ? 'Ukuran foto maksimal 2 MB.'
                            : 'Ukuran logo maksimal 1 MB.'
                    );

                    this.value = '';
                    return;
                }

                if (currentPreviewUrl) {
                    URL.revokeObjectURL(currentPreviewUrl);
                }

                currentPreviewUrl = URL.createObjectURL(file);

                preview.src = currentPreviewUrl;
                preview.style.display = 'block';

                if (placeholder) {
                    placeholder.style.display = 'none';
                }
            });
        }

        setupImagePreview(
            'image',
            'imagePreview',
            'imagePlaceholder'
        );

        setupImagePreview(
            'logo',
            'logoPreview',
            'logoPlaceholder'
        );

        // Indikator ketika formulir dikirim.
        form.addEventListener('submit', function () {
            if (!submitBtn) return;

            submitBtn.disabled = true;

            submitBtn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
                'Menyimpan...';
        });

        // Tampilkan nilai awal ketika halaman dibuka.
        updateDisplay();

    })();
</script>
@endpush
