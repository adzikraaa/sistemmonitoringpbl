@extends('layouts.koordinator')

@section('title', 'Semester & Periode — SIM-PBL')
@section('breadcrumb_title', 'Semester & Periode')

@push('styles')
<style>
    /* ── Typography & Base Tokens (Sesuai Standar Figma SIM-PBL) ── */
    .figma-title-eyebrow {
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--sim-text-light);
        margin: 0 0 6px 0;
    }

    .figma-title-h1 {
        font-family: 'DM Serif Display', Georgia, serif;
        font-size: 38px;
        font-weight: 400;
        color: var(--sim-brown-dark);
        margin: 0 0 6px 0;
        line-height: 1.15;
    }

    .figma-title-desc {
        font-size: 13.5px;
        color: var(--sim-text-muted);
        margin: 0;
        line-height: 1.5;
    }

    /* ── Buttons ── */
    .btn-figma-primary {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: var(--sim-brown-btn);
        color: #FAF8F5;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s, transform 0.1s;
        white-space: nowrap;
    }
    .btn-figma-primary:hover {
        background: var(--sim-brown-btn-hover);
    }
    .btn-figma-primary:active {
        transform: scale(0.99);
    }

    .btn-figma-outline {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #FFFFFF;
        color: var(--sim-brown-dark);
        border: 1px solid var(--sim-border-input);
        border-radius: 8px;
        padding: 9px 20px;
        font-family: 'Inter', sans-serif;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background 0.15s, border-color 0.15s;
    }
    .btn-figma-outline:hover {
        background: #F8F5F0;
        border-color: #C8BFB4;
    }

    /* ── Cards & Grid System ── */
    .figma-bottom-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 24px;
        align-items: stretch;
    }

    .figma-card {
        background: #FFFFFF;
        border: 1px solid var(--sim-border-warm);
        border-radius: 16px;
        padding: 28px 32px;
        box-shadow: 0 1px 3px rgba(44, 26, 14, 0.03);
        box-sizing: border-box;
    }

    .figma-card-title {
        font-family: 'DM Serif Display', Georgia, serif;
        font-size: 24px;
        font-weight: 400;
        color: var(--sim-brown-dark);
        margin: 0 0 4px 0;
    }
    .figma-card-subtitle {
        font-size: 12.5px;
        color: var(--sim-text-muted);
        margin: 0 0 24px 0;
    }

    .figma-form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin-bottom: 16px;
    }
    .figma-form-group {
        margin-bottom: 16px;
    }
    .figma-form-label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--sim-brown-dark);
        margin-bottom: 7px;
    }
    .figma-input, .figma-input-select {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--sim-border-input);
        border-radius: 8px;
        font-size: 13.5px;
        font-family: 'Inter', sans-serif;
        color: var(--sim-brown-dark);
        background: #FFFFFF;
        box-sizing: border-box;
        outline: none;
        transition: border-color 0.15s;
    }
    .figma-input:focus, .figma-input-select:focus {
        border-color: var(--sim-brown-dark);
    }

    /* ── Status Badges ── */
    .figma-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 12px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
    }
    .figma-status-badge--active {
        background: var(--sim-green-badge-bg);
        color: var(--sim-green-badge-text);
    }
    .figma-status-badge--inactive {
        background: #FDF2F2;
        color: #9B1C1C;
    }
    .figma-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }
    .figma-status-badge--active .figma-status-dot { background: var(--sim-green-badge-dot); }
    .figma-status-badge--inactive .figma-status-dot { background: #DC2626; }

    /* ── Table Card ── */
    .figma-table-card {
        background: #FFFFFF;
        border: 1px solid var(--sim-border-warm);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(44, 26, 14, 0.03);
        margin-top: 28px;
    }
    .figma-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        text-align: left;
    }
    .figma-table thead tr {
        background: var(--sim-cream-head);
        border-bottom: 1px solid var(--sim-border-warm);
    }
    .figma-table th {
        padding: 12px 20px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--sim-text-muted);
    }
    .figma-table th.col-aksi {
        text-align: right;
        padding-right: 28px;
    }
    .figma-table tbody tr {
        border-bottom: 1px solid #EFEAE2;
        transition: background 0.12s ease;
    }
    .figma-table tbody tr:last-child {
        border-bottom: none;
    }
    .figma-table tbody tr:hover {
        background: #FCFAF6;
    }
    .figma-table td {
        padding: 18px 20px;
        vertical-align: middle;
        color: var(--sim-brown-dark);
    }
    .figma-table td.col-aksi {
        text-align: right;
        padding-right: 28px;
    }

    /* Flash Alerts */
    .figma-alert {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 18px;
        border-radius: 10px;
        font-size: 13px;
        margin-bottom: 24px;
    }
    .figma-alert--success {
        background: var(--sim-green-badge-bg);
        color: var(--sim-green-badge-text);
        border: 1px solid #D1E5CF;
    }
    .figma-alert--error {
        background: #FDF2F2;
        color: #9B1C1C;
        border: 1px solid #F8B4B4;
    }

    /* Modal Styling */
    .figma-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(43, 34, 29, 0.45);
        backdrop-filter: blur(2px);
        z-index: 300;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .figma-modal-overlay.open {
        display: flex;
    }
    .figma-modal {
        background: #FFFFFF;
        border-radius: 16px;
        padding: 32px;
        width: 100%;
        max-width: 520px;
        box-shadow: 0 20px 48px rgba(34, 23, 16, 0.18);
    }

    @media (max-width: 992px) {
        .figma-bottom-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

{{-- Flash Message Success --}}
@if(session('success'))
<div class="figma-alert figma-alert--success">
    <span>{{ session('success') }}</span>
</div>
@endif

@if($errors->any() && old('_form_mode') !== 'create')
<div class="figma-alert figma-alert--error">
    <div>
        <strong>Gagal menyimpan periode:</strong>
        <ul style="margin: 4px 0 0 18px; padding: 0;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

{{-- ═══════════ 1. Judul Halaman Standar Figma ═══════════ --}}
<div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 28px;">
    <div>
        <p class="figma-title-eyebrow">SIM-PBL / ADMINISTRASI PROGRAM</p>
        <h1 class="figma-title-h1">Semester & Periode</h1>
        <p class="figma-title-desc">Atur kalender pelaksanaan dan semester acuan untuk seluruh aktivitas PBL.</p>
    </div>

    <button type="button" class="btn-figma-primary" onclick="openModalTambah()">
        Tambah semester
    </button>
</div>

{{-- ═══════════ 2. Grid 2 Kolom (Pengaturan Semester & Sidebar Info) ═══════════ --}}
<div class="figma-bottom-grid">
    
    <!-- KOLOM KIRI: Pengaturan Semester Berjalan -->
    <div class="figma-card">
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 4px;">
            <h2 class="figma-card-title">Pengaturan semester berjalan</h2>
            @if($periodeAktif && $periodeAktif->is_aktif)
                <span class="figma-status-badge figma-status-badge--active">
                    <span class="figma-status-dot"></span>
                    <span>Aktif</span>
                </span>
            @else
                <span class="figma-status-badge figma-status-badge--inactive">
                    <span class="figma-status-dot"></span>
                    <span>Nonaktif</span>
                </span>
            @endif
        </div>
        <p class="figma-card-subtitle">Perubahan berlaku untuk seluruh kelas, kelompok, dan dosen.</p>

        @if($periodeAktif)
        @php
            $isEditOld = old('_form_mode') === 'edit';
            $namaSemesterEdit = $isEditOld ? (string) old('nama_periode', '') : $periodeAktif->namaSemester();
            $tahunAkademikEdit = $isEditOld ? (string) old('tahun_akademik', '') : $periodeAktif->tahun_akademik;
            $tanggalMulaiEdit = $isEditOld ? (string) old('tanggal_mulai', '') : $periodeAktif->tanggal_mulai->format('Y-m-d');
            $tanggalSelesaiEdit = $isEditOld ? (string) old('tanggal_selesai', '') : $periodeAktif->tanggal_selesai->format('Y-m-d');
        @endphp
        <form action="{{ route('koordinator.periode.update', $periodeAktif->id) }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="_form_mode" value="edit">

            <div style="font-size: 10.5px; font-weight: 700; letter-spacing: 0.1em; color: var(--sim-text-light); text-transform: uppercase; margin-bottom: 12px;">
                SEMESTER UTAMA
            </div>

            <div class="figma-form-row">
                <div class="figma-form-group" style="margin: 0;">
                    <label class="figma-form-label">Nama semester</label>
                    <select name="nama_periode" class="figma-input-select" required>
                        <option value="Ganjil" {{ $namaSemesterEdit === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                        <option value="Genap" {{ $namaSemesterEdit === 'Genap' ? 'selected' : '' }}>Genap</option>
                    </select>
                </div>
                <div class="figma-form-group" style="margin: 0;">
                    <label class="figma-form-label">Tahun akademik</label>
                    <input type="text" name="tahun_akademik" value="{{ $tahunAkademikEdit }}" placeholder="Contoh: 2026/2027" class="figma-input" required>
                </div>
            </div>

            <div class="figma-form-row">
                <div class="figma-form-group" style="margin: 0;">
                    <label class="figma-form-label">Tanggal mulai</label>
                    <input type="date" name="tanggal_mulai" value="{{ $tanggalMulaiEdit }}" class="figma-input" required>
                </div>
                <div class="figma-form-group" style="margin: 0;">
                    <label class="figma-form-label">Tanggal selesai</label>
                    <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesaiEdit }}" class="figma-input" required>
                </div>
            </div>


            {{-- Informasi dekoratif lama dihapus dari tampilan.
            <div style="background: var(--sim-cream-head); border: 1px solid var(--sim-border-warm); border-radius: 12px; padding: 14px 16px; display: flex; align-items: flex-start; gap: 12px; margin-bottom: 20px;">
                <span style="font-size: 16px;">ℹ️</span>
                <div>
                    <h4 style="font-size: 13px; font-weight: 700; color: var(--sim-brown-dark); margin: 0 0 2px 0;">
                        Status: {{ $periodeAktif->is_aktif ? 'Semester Aktif' : 'Semester Nonaktif' }}
                    </h4>
                    <p style="font-size: 12px; color: var(--sim-text-muted); margin: 0;">
                        Untuk mengubah semester aktif, gunakan tombol <strong>Aktifkan</strong> pada tabel riwayat di bawah.
                    </p>
                </div>
            </div>

            <!-- Warning Notice -->
            <div style="background: #FAF8F5; border: 1px solid var(--sim-border-warm); border-radius: 12px; padding: 14px 16px; display: flex; align-items: flex-start; gap: 12px; margin-bottom: 24px;">
                <span style="color: var(--sim-text-muted); font-size: 14px;">🛡️</span>
                <div>
                    <h5 style="font-size: 12.5px; font-weight: 600; color: var(--sim-brown-dark); margin: 0 0 2px 0;">Tidak ada periode aktif yang tumpang tindih</h5>
                    <p style="font-size: 11.5px; color: var(--sim-text-muted); margin: 0;">Rentang tanggal valid. Sistem menolak aktivasi jika beririsan dengan semester lain yang masih aktif.</p>
                </div>
            </div>

            --}}
            <!-- Action Buttons -->
            <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 16px; border-top: 1px solid var(--sim-border-warm);">
               @if($periodeAktif && $periodeAktif->is_aktif)
                    <button type="button" onclick="if(confirm('Yakin ingin menonaktifkan semester aktif ini?')) document.getElementById('form-nonaktifkan-periode').submit();" style="color: #DC2626; background: none; border: none; font-size: 13px; font-weight: 500; cursor: pointer; text-decoration: underline; padding: 0;">
                        Nonaktifkan semester
                    </button>
                @else
                    <span></span>
                @endif

                <div style="display: flex; align-items: center; gap: 10px;">
                    <!-- DIPERBAIKI: Menggunakan window.location.reload() agar tombol batal mereset form -->
                    <button type="button" class="btn-figma-outline" onclick="window.location.reload();">Batal</button>
                    <button type="submit" class="btn-figma-primary">
                        Simpan perubahan
                    </button>
                </div>
            </div>
        </form>

        @if($periodeAktif && $periodeAktif->is_aktif)
            <form id="form-nonaktifkan-periode" action="{{ route('koordinator.periode.deactivate', $periodeAktif) }}" method="POST" style="display: none;">
                @csrf
            </form>
        @endif
        @else
            <div style="padding: 32px 0; text-align: center; color: var(--sim-text-muted);">
                <p style="margin: 0 0 6px; font-weight: 600; color: var(--sim-brown-dark);">Belum ada semester aktif</p>
                <p style="margin: 0; font-size: 12.5px;">Aktifkan salah satu semester pada tabel riwayat atau tambahkan semester baru.</p>
            </div>
        @endif
    </div>

    {{-- Kartu penjelasan dan angka fallback "Satu periode, satu acuan" dihapus dari tampilan.
    <div style="display: flex; flex-direction: column; gap: 18px;">
        <div class="figma-card" style="padding: 24px;">
            <h3 style="font-family: 'DM Serif Display', Georgia, serif; font-size: 20px; color: var(--sim-brown-dark); margin: 0 0 8px 0;">Satu periode, satu acuan</h3>
            <p style="font-size: 12.5px; color: var(--sim-text-muted); line-height: 1.5; margin: 0 0 18px 0;">
                Aktivasi semester mengubah filter default dashboard, penugasan dosen, kelompok PBL, dan jadwal milestone global.
            </p>

            <div style="display: flex; flex-direction: column; gap: 10px; font-size: 13px; color: var(--sim-brown-dark); border-top: 1px solid var(--sim-border-warm); padding-top: 16px;">
                <div><span style="color: var(--sim-text-muted); margin-right: 6px;">•</span><strong>{{ $periodeAktif ? $periodeAktif->kelas_count : 3 }}</strong> kelas terhubung</div>
                <div><span style="color: var(--sim-text-muted); margin-right: 6px;">•</span><strong>{{ $periodeAktif ? ($periodeAktif->kelompok_count * 4) : 72 }}</strong> mahasiswa</div>
                <div><span style="color: var(--sim-text-muted); margin-right: 6px;">•</span><strong>{{ $periodeAktif ? $periodeAktif->milestone_count : 5 }}</strong> milestone global</div>
            </div>
        </div>

        <div style="background: var(--sim-cream-head); border: 1px solid var(--sim-border-warm); border-radius: 16px; padding: 20px; font-size: 12.5px; color: var(--sim-text-body);">
            <div style="display: flex; align-items: center; gap: 8px; font-weight: 600; color: var(--sim-brown-dark); margin-bottom: 4px;">
                <span>🛡️</span>
                <span>Sebelum menonaktifkan</span>
            </div>
            <p style="font-size: 12px; color: var(--sim-text-muted); margin: 0; line-height: 1.5; padding-left: 24px;">
                Pastikan aktivitas PBL sudah ditinjau. Data dan riwayat semester tetap tersimpan; aktivitas baru tidak dapat ditambahkan.
            </p>
        </div>
    </div>
    --}}

</div>

{{-- ═══════════ 3. Tabel Riwayat Semester ═══════════ --}}
<div class="figma-table-card">
    <div style="display: flex; align-items: center; justify-content: space-between; padding: 20px 24px 16px 24px; border-bottom: 1px solid var(--sim-border-warm);">
        <h2 style="font-family: 'DM Serif Display', Georgia, serif; font-size: 22px; color: var(--sim-brown-dark); margin: 0;">Riwayat semester</h2>
        <span style="font-size: 12.5px; color: var(--sim-text-muted);">{{ $riwayatPeriode->count() }} periode akademik</span>
    </div>

    <table class="figma-table">
        <thead>
            <tr>
                <th style="width: 25%;">SEMESTER</th>
                <th style="width: 30%;">PERIODE PELAKSANAAN</th>
                <th style="width: 15%;">STATUS</th>
                <th style="width: 18%;">KELAS / KELOMPOK</th>
                <th class="col-aksi" style="width: 12%;">TINDAKAN</th>
            </tr>
        </thead>
        <tbody>
            @foreach($riwayatPeriode as $row)
                <tr>
                    <td style="font-weight: 700; color: var(--sim-brown-dark);">
                        {{ $row->labelPeriode() }}
                    </td>
                    <td style="color: var(--sim-text-muted);">
                        {{ $row->tanggal_mulai->locale('id')->translatedFormat('d M Y') }} - {{ $row->tanggal_selesai->locale('id')->translatedFormat('d M Y') }}
                    </td>
                    <td>
                        @if($row->is_aktif)
                            <span class="figma-status-badge figma-status-badge--active">
                                <span class="figma-status-dot"></span>
                                <span>Aktif</span>
                            </span>
                        @else
                            <span class="figma-status-badge figma-status-badge--inactive">
                                <span class="figma-status-dot"></span>
                                <span>Nonaktif</span>
                            </span>
                        @endif
                    </td>
                    <td style="color: var(--sim-text-muted);">
                        {{ $row->kelas_count }} kelas / {{ $row->kelompok_count }} kelompok
                    </td>
                    <td class="col-aksi">
                        @if(!$row->is_aktif)
                            <form action="{{ route('koordinator.periode.activate', $row) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" style="background: none; border: none; color: var(--sim-brown-btn); font-weight: 600; font-size: 13px; cursor: pointer; text-decoration: underline;">
                                    Aktifkan
                                </button>
                            </form>
                        @else
                            <button type="button" onclick="window.scrollTo({top: 0, behavior: 'smooth'});" style="background: none; border: none; color: var(--sim-brown-btn); font-weight: 600; font-size: 13px; cursor: pointer; text-decoration: underline;">
                                Edit periode
                            </button>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

{{-- ═══════════ Modal Tambah Semester ═══════════ --}}
@php
    $isCreateOld = old('_form_mode') === 'create';
    $namaSemesterModal = $isCreateOld ? (string) old('nama_periode', '') : '';
    $tahunAkademikModal = $isCreateOld ? (string) old('tahun_akademik', '') : '';
    $tanggalMulaiModal = $isCreateOld ? (string) old('tanggal_mulai', '') : '';
    $tanggalSelesaiModal = $isCreateOld ? (string) old('tanggal_selesai', '') : '';
    $isAktifModal = $isCreateOld && (bool) old('is_aktif');
@endphp
<div id="modal-tambah-semester" class="figma-modal-overlay">
    <div class="figma-modal" role="dialog" aria-modal="true">
        <h3 style="font-family: 'DM Serif Display', Georgia, serif; font-size: 24px; font-weight: 400; color: var(--sim-brown-dark); margin: 0 0 6px 0;">
            Tambah Semester Baru
        </h3>
        <p style="font-size: 13px; color: var(--sim-text-muted); margin: 0 0 20px 0;">
            Buat semester baru untuk kalender akademik PBL.
        </p>
        @if($errors->any() && $isCreateOld)
            <div id="modal-tambah-error" class="figma-alert figma-alert--error" style="margin-bottom: 16px;">
                <span>{{ $errors->first() }}</span>
            </div>
        @endif
        <!-- Tambahkan id="form-tambah-semester" pada tag form -->
        <form id="form-tambah-semester" action="{{ route('koordinator.periode.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_form_mode" value="create">

            <div class="figma-form-group">
                <label class="figma-form-label">Nama Semester <span style="color:#DC2626">*</span></label>
                <select name="nama_periode" class="figma-input-select" required>
                    <option value="" disabled {{ $namaSemesterModal === '' ? 'selected' : '' }}>-- Pilih Semester --</option>
                    <option value="Ganjil" {{ $namaSemesterModal === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                    <option value="Genap" {{ $namaSemesterModal === 'Genap' ? 'selected' : '' }}>Genap</option>
                </select>
            </div>

            <div class="figma-form-group">
                <label class="figma-form-label">Tahun Akademik <span style="color:#DC2626">*</span></label>
                <input type="text" name="tahun_akademik" value="{{ $tahunAkademikModal }}" placeholder="cth: 2026/2027" class="figma-input" required>
            </div>

            <div class="figma-form-row">
                <div class="figma-form-group" style="margin: 0;">
                    <label class="figma-form-label">Tanggal Mulai <span style="color:#DC2626">*</span></label>
                    <input type="date" name="tanggal_mulai" value="{{ $tanggalMulaiModal }}" class="figma-input" required>
                </div>
                <div class="figma-form-group" style="margin: 0;">
                    <label class="figma-form-label">Tanggal Selesai <span style="color:#DC2626">*</span></label>
                    <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesaiModal }}" class="figma-input" required>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 8px; margin-top: 14px;">
                <input type="checkbox" name="is_aktif" id="is_aktif_baru" value="1" {{ $isAktifModal ? 'checked' : '' }}>
                <label for="is_aktif_baru" style="font-size: 12.5px; font-weight: 600; color: var(--sim-brown-dark);">Langsung jadikan semester aktif</label>
            </div>

            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 10px; margin-top: 24px;">
                <button type="button" class="btn-figma-outline" onclick="closeModalTambah()">Batal</button>
                <button type="submit" class="btn-figma-primary">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openModalTambah() {
        document.getElementById('modal-tambah-semester').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeModalTambah() {
        const modal = document.getElementById('modal-tambah-semester');
        const form = document.getElementById('form-tambah-semester');
        const errorBox = document.getElementById('modal-tambah-error');

        // Kosongkan input & pesan error validasi saat modal ditutup/dibatalkan
        if (form) {
            form.reset();
            const selectNama = form.querySelector('select[name="nama_periode"]');
            const inputTahun = form.querySelector('input[name="tahun_akademik"]');
            const inputMulai = form.querySelector('input[name="tanggal_mulai"]');
            const inputSelesai = form.querySelector('input[name="tanggal_selesai"]');
            const checkboxAktif = form.querySelector('input[name="is_aktif"]');

            if (selectNama) selectNama.value = '';
            if (inputTahun) inputTahun.value = '';
            if (inputMulai) inputMulai.value = '';
            if (inputSelesai) inputSelesai.value = '';
            if (checkboxAktif) checkboxAktif.checked = false;
        }

        if (errorBox) {
            errorBox.style.display = 'none';
        }

        modal.classList.remove('open');
        document.body.style.overflow = '';
    }

    document.getElementById('modal-tambah-semester').addEventListener('click', function(e) {
        if (e.target === this) closeModalTambah();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModalTambah();
    });

    document.addEventListener('DOMContentLoaded', function () {
        @if($errors->any() && old('_form_mode') === 'create')
            openModalTambah();
        @elseif($errors->any())
            window.scrollTo({ top: 0, behavior: 'smooth' });
        @endif
    });
</script>
@endpush