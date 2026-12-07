
@extends('layouts.app')

@section('title', 'Tambah Kursus | KursusKu')

@push('styles')
    @include('courses._theme')
    @include('courses._form')

    <style>
        .kc-create-intro {
            max-width: 850px;
        }

        .kc-create-section {
            margin-bottom: 1.25rem;
        }

        .kc-create-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .kc-create-actions > div:last-child {
            display: flex;
            gap: .65rem;
            flex-wrap: wrap;
        }

        .kc-create-sticky {
            position: sticky;
            top: 100px;
        }

        .kc-pv-name {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -.3px;
            margin: .9rem 0 .5rem;
            word-break: break-word;
            line-height: 1.45;
            color: #fff;
        }

        .kc-pv-desc {
            font-size: .85rem;
            color: rgba(255,255,255,.72);
            min-height: 2.6em;
            word-break: break-word;
            line-height: 1.65;
            margin-bottom: 1.1rem;
            white-space: pre-line;
        }

        .kc-pv-status {
            display: inline-block;
            font-size: .72rem;
            font-weight: 800;
            padding: .3rem .75rem;
            border-radius: 999px;
            background: #fff;
            float: right;
        }

        .kc-pv-status.draft {
            color: #92400e;
        }

        .kc-pv-status.open {
            color: #047857;
        }

        .kc-pv-status.closed {
            color: #b91c1c;
        }

        .kc-pv-code {
            display: inline-flex;
            align-items: center;
            padding: .45rem .8rem;
            border-radius: 8px;
            background: var(--kc-yellow);
            color: var(--kc-dark);
            font-size: .8rem;
            font-weight: 800;
            letter-spacing: .3px;
        }

        .kc-pv-facts {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .kc-pv-facts > div {
            min-width: 0;
            padding: 12px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 11px;
            background: rgba(255,255,255,.08);
        }

        .kc-pv-facts small {
            display: block;
            margin-bottom: 5px;
            color: rgba(255,255,255,.7);
            font-size: .75rem;
            font-weight: 600;
        }

        .kc-pv-facts strong {
            display: block;
            color: #fff;
            font-size: .95rem;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .kc-pv-facts strong.yellow {
            color: var(--kc-yellow);
        }

        .kc-track {
            height: 9px;
            background: #e6eeeb;
            border-radius: 999px;
            overflow: hidden;
        }

        .kc-bar {
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, var(--kc-yellow), var(--kc-yellow-dark));
            border-radius: 999px;
            transition: width .25s ease;
        }

        .kc-check {
            display: flex;
            align-items: center;
            gap: .6rem;
            font-size: .85rem;
            color: var(--kc-muted);
            padding: .35rem 0;
            transition: color .2s ease;
        }

        .kc-check i {
            width: 19px;
            height: 19px;
            flex: 0 0 19px;
            border-radius: 50%;
            border: 1.5px solid #c5d3cf;
            display: grid;
            place-items: center;
            font-style: normal;
            font-size: .65rem;
            font-weight: 800;
            color: transparent;
            transition: .2s ease;
        }

        .kc-check.done {
            color: var(--kc-ink);
            font-weight: 700;
        }

        .kc-check.done i {
            background: var(--kc-teal);
            border-color: var(--kc-teal);
            color: #fff;
        }

        .kc-create-error {
            padding: 1.15rem 1.25rem;
            border: 1px solid #f3c4c4;
            border-left: 4px solid #dc2626;
            border-radius: 12px;
            background: #fff7f7;
            color: #842029;
        }

        .kc-create-error ul {
            padding-left: 1.2rem;
        }

        .kc-create-error li {
            margin-top: .25rem;
        }

        .kc-create-actions .kc-btn {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        #submitBtn:disabled {
            opacity: .75;
            cursor: not-allowed;
        }

        @media (max-width: 991.98px) {
            .kc-create-sticky {
                position: static;
            }
        }

        @media (max-width: 575.98px) {
            .kc-create-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .kc-create-actions > div:last-child {
                display: grid;
                grid-template-columns: 1fr 1.5fr;
            }

            .kc-create-actions .kc-btn {
                width: 100%;
                padding-left: .65rem;
                padding-right: .65rem;
                font-size: .85rem;
            }

            .kc-pv-facts {
                gap: 8px;
            }

            .kc-pv-facts > div {
                padding: 10px;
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
                Tambah Kursus
            </div>

            <div class="kc-create-intro">
                <div class="kc-eyebrow">Form Kursus Baru</div>

                <h1 class="kc-title mt-3 mb-3">
                    Tambah <mark>Kursus</mark>
                </h1>

                <p class="kc-lead mb-0">
                    Isi data kursus pada tiga bagian berikut.
                    Kartu pratinjau di sisi kanan akan diperbarui
                    secara otomatis saat Anda mengetik.
                </p>
            </div>

        </div>
    </section>

    {{-- FORM --}}
    <section class="kc-body">
        <div class="container">

            {{-- RINGKASAN ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="kc-create-error mb-4">

                    <div class="fw-bold mb-2">
                        Terdapat {{ $errors->count() }} kesalahan.
                        Data belum dapat disimpan.
                    </div>

                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>
            @endif

            <form method="POST"
                  action="{{ route('courses.store') }}"
                  id="courseForm"
                  novalidate>

                @csrf

                <div class="row g-4">

                    {{-- KOLOM FORM --}}
                    <div class="col-lg-8">

                        {{-- 1. INFORMASI DASAR --}}
                        <section class="kc-card kc-card-top kc-section kc-create-section">

                            <div class="kc-head">
                                <div class="kc-num">1</div>

                                <div>
                                    <h2>Informasi Dasar</h2>
                                    <p>Identitas kursus yang akan tampil di daftar.</p>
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
                                           value="{{ old('code') }}"
                                           required
                                           maxlength="20"
                                           placeholder="WEB-101"
                                           autocomplete="off">

                                    @error('code')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="kc-hint">
                                            Unik, maksimal 20 karakter.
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
                                           value="{{ old('name') }}"
                                           required
                                           maxlength="120"
                                           placeholder="Contoh: Web Dasar"
                                           autocomplete="off">

                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @else
                                        <div class="kc-hint">
                                            Minimal 3 dan maksimal 120 karakter.
                                        </div>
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
                                              maxlength="2000"
                                              placeholder="Jelaskan secara singkat materi yang dipelajari peserta...">{{ old('description') }}</textarea>

                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                </div>

                            </div>
                        </section>

                        {{-- 2. BIAYA DAN KAPASITAS --}}
                        <section class="kc-card kc-card-top kc-section kc-create-section">

                            <div class="kc-head">
                                <div class="kc-num">2</div>

                                <div>
                                    <h2>Biaya &amp; Kapasitas</h2>
                                    <p>Tentukan biaya pendaftaran dan jumlah peserta maksimal.</p>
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
                                               value="{{ old('fee', 0) }}"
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
                                        &middot; isi 0 jika gratis.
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
                                               value="{{ old('quota', 20) }}"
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
                        <section class="kc-card kc-card-top kc-section kc-create-section">

                            <div class="kc-head">
                                <div class="kc-num">3</div>

                                <div>
                                    <h2>Jadwal &amp; Publikasi</h2>
                                    <p>Atur tanggal mulai dan status pendaftaran kursus.</p>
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
                                           value="{{ old('start_date') }}"
                                           required>

                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                                        <span class="kc-hint m-0">Pilih cepat:</span>

                                        <button type="button" class="kc-chip" data-days="7">
                                            +7 hari
                                        </button>

                                        <button type="button" class="kc-chip" data-days="14">
                                            +14 hari
                                        </button>

                                        <button type="button" class="kc-chip" data-days="30">
                                            +30 hari
                                        </button>
                                    </div>
                                </div>

                            </div>

                            <div class="mt-4">

                                <label class="form-label d-block">
                                    Status Pendaftaran<span class="req">*</span>
                                </label>

                                @php
                                    $statusOld = old('status', 'draft');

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
                                                   @checked($statusOld === $value)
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

                        {{-- TOMBOL AKSI --}}
                        <div class="kc-card kc-actions">

                            <div class="kc-create-actions">

                                <div class="small text-muted">
                                    <span class="text-danger fw-bold">*</span>
                                    Wajib diisi
                                </div>

                                <div>
                                    <a class="kc-btn kc-btn-outline"
                                       href="{{ route('courses.index') }}">
                                        Batal
                                    </a>

                                    <button class="kc-btn kc-btn-yellow"
                                            type="submit"
                                            id="submitBtn">
                                        Simpan Kursus
                                    </button>
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- KOLOM PRATINJAU --}}
                    <div class="col-lg-4">

                        <div class="kc-create-sticky">

                            {{-- KARTU PRATINJAU --}}
                            <div class="kc-panel mb-4">

                                <div class="kc-panel-label">
                                    Pratinjau
                                    <span class="kc-pv-status draft" id="pvStatus">
                                        Draft
                                    </span>
                                </div>

                                <span class="kc-pv-code" id="pvCode">
                                    KODE
                                </span>

                                <div class="kc-pv-name" id="pvName">
                                    Nama kursus
                                </div>

                                <div class="kc-pv-desc" id="pvDesc">
                                    Deskripsi kursus akan tampil di sini.
                                </div>

                                <div class="kc-pv-facts">

                                    <div>
                                        <small>Biaya</small>
                                        <strong class="yellow" id="pvFee">
                                            Gratis
                                        </strong>
                                    </div>

                                    <div>
                                        <small>Kuota</small>
                                        <strong id="pvQuota">
                                            20 peserta
                                        </strong>
                                    </div>

                                    <div style="grid-column: span 2;">
                                        <small>Tanggal Mulai</small>
                                        <strong id="pvDate">
                                            Belum dipilih
                                        </strong>
                                    </div>

                                </div>

                            </div>

                            {{-- INDIKATOR KELENGKAPAN --}}
                            <div class="kc-card kc-card-top p-4">

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold">Kelengkapan Data</span>

                                    <span class="small fw-bold"
                                          style="color:var(--kc-teal)"
                                          id="progText">
                                        0%
                                    </span>
                                </div>

                                <div class="kc-track mb-3">
                                    <div class="kc-bar" id="progBar"></div>
                                </div>

                                <div class="kc-check" data-check="code">
                                    <i>&#10003;</i>
                                    Kode kursus
                                </div>

                                <div class="kc-check" data-check="name">
                                    <i>&#10003;</i>
                                    Nama kursus
                                </div>

                                <div class="kc-check" data-check="desc">
                                    <i>&#10003;</i>
                                    Deskripsi
                                </div>

                                <div class="kc-check" data-check="date">
                                    <i>&#10003;</i>
                                    Tanggal mulai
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
        const $ = id => document.getElementById(id);

        const codeInput = $('code');
        const nameInput = $('name');
        const descInput = $('description');
        const feeInput = $('fee');
        const quotaInput = $('quota');
        const dateInput = $('start_date');
        const form = $('courseForm');
        const submitBtn = $('submitBtn');

        if (!form) return;

        const statusLabel = {
            draft: 'Draft',
            open: 'Open',
            closed: 'Closed'
        };

        function formatRupiah(value) {
            const number = parseInt(value, 10) || 0;

            if (number === 0) {
                return 'Gratis';
            }

            return 'Rp ' + number.toLocaleString('id-ID');
        }

        function currentStatus() {
            const selected = document.querySelector(
                'input[name="status"]:checked'
            );

            return selected ? selected.value : 'draft';
        }

        function setCheck(key, done) {
            const element = document.querySelector(
                '[data-check="' + key + '"]'
            );

            if (element) {
                element.classList.toggle('done', done);
            }
        }

        function formatDate(value) {
            if (!value) {
                return 'Belum dipilih';
            }

            const parts = value.split('-');

            return parts[2] + '/' + parts[1] + '/' + parts[0];
        }

        function update() {
            const code = codeInput.value.trim().toUpperCase();
            const name = nameInput.value.trim();
            const desc = descInput.value.trim();
            const date = dateInput.value;
            const status = currentStatus();

            // Perbarui kartu pratinjau.
            $('pvCode').textContent = code || 'KODE';

            $('pvName').textContent = name || 'Nama kursus';

            $('pvDesc').textContent = desc
                ? (desc.length > 110 ? desc.slice(0, 110) + '...' : desc)
                : 'Deskripsi kursus akan tampil di sini.';

            $('pvFee').textContent = formatRupiah(feeInput.value);

            $('pvQuota').textContent =
                (quotaInput.value || 0) + ' peserta';

            $('pvDate').textContent = formatDate(date);

            $('pvStatus').textContent = statusLabel[status];

            $('pvStatus').className = 'kc-pv-status ' + status;

            // Perbarui informasi biaya dan jumlah karakter.
            $('feeText').textContent = formatRupiah(feeInput.value);

            $('descCount').textContent = descInput.value.length;

            // Perbarui indikator kelengkapan.
            const done = {
                code: !!code,
                name: !!name,
                desc: !!desc,
                date: !!date
            };

            Object.keys(done).forEach(key => {
                setCheck(key, done[key]);
            });

            const percentage =
                Object.values(done).filter(Boolean).length * 25;

            $('progBar').style.width = percentage + '%';

            $('progText').textContent = percentage + '%';
        }

        // Kode kursus otomatis menjadi huruf besar.
        codeInput.addEventListener('input', function () {
            const position = this.selectionStart;

            this.value = this.value.toUpperCase();

            this.setSelectionRange(position, position);

            update();
        });

        // Pengatur kuota peserta.
        document.querySelectorAll('.kc-stepper [data-step]').forEach(button => {
            button.addEventListener('click', function () {
                const step = parseInt(this.dataset.step, 10);

                const current = parseInt(quotaInput.value, 10) || 0;

                const next = current + step;

                quotaInput.value = Math.min(500, Math.max(1, next));

                update();
            });
        });

        // Pilihan cepat tanggal mulai.
        document.querySelectorAll('[data-days]').forEach(button => {
            button.addEventListener('click', function () {
                const days = parseInt(this.dataset.days, 10);

                const date = new Date();

                date.setDate(date.getDate() + days);

                const year = date.getFullYear();

                const month = String(
                    date.getMonth() + 1
                ).padStart(2, '0');

                const day = String(
                    date.getDate()
                ).padStart(2, '0');

                dateInput.value = year + '-' + month + '-' + day;

                update();
            });
        });

        // Perubahan input memperbarui pratinjau.
        [
            nameInput,
            descInput,
            feeInput,
            quotaInput,
            dateInput
        ].forEach(input => {
            input.addEventListener('input', update);
            input.addEventListener('change', update);
        });

        // Perubahan status memperbarui pratinjau.
        document.querySelectorAll('input[name="status"]').forEach(radio => {
            radio.addEventListener('change', update);
        });

        // Indikator saat formulir dikirim.
        form.addEventListener('submit', function () {
            if (!submitBtn) return;

            submitBtn.disabled = true;

            submitBtn.innerHTML =
                '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' +
                'Menyimpan...';
        });

        // Tampilkan data awal saat halaman dibuka.
        update();

    })();
</script>
@endpush
