@extends('layouts.koordinator')

@section('title', 'Detail Kelompok PBL')
@section('breadcrumb_title', 'Kelompok PBL')

@section('content')
@php
    $group = $kelompok;
    $projectName = $group->nama_kelompok ?? 'Sistem Inventaris Laboratorium';
    $projectTitle = $group->judul_proyek ?? 'Pengembangan sistem pencatatan inventaris laboratorium, perizinan, dan monitoring alat praktikum.';
    $statusKelompok = ($group->status ?? 'Aktif') === 'Aktif' ? 'Aktif' : 'Nonaktif';
    $kelas = $group->kelas?->nama_kelas ?? 'SIB 3C';
    $periode = $group->periode?->nama_periode ?? 'Ganjil 2026/2027';
    $daftarPengampu = $group->kelas?->dosenPengampu ?? collect();
    $milestone = 40;
    $nextDate = now()->addDays(10)->translatedFormat('d F Y');
    $members = $group->anggotaKelompok ?? collect();
@endphp

<style>
    /* Taruh variabel warnamu di sini */
    :root {
        --dp-green:       #3B7454;
        --dp-green-light: #D6ECDE;
        --dp-green-pale:  #EAF4EE;
        --dp-brown:       #2D2621;
        --dp-brown-deep:  #261E19;
        --dp-taupe:       #A3978A;
        --dp-ochre:       #B87C2B;
        --dp-gold:        #CBA153;
        --dp-beige:       #E8E2D8;
        --dp-ivory:       #F4F0E8;
        --dp-offwhite:    #FAF8F4;
        --dp-border:      #CFC7BC;
        --dp-border-light:#E3DDD6;
    }

    .sim-detail-page {
        background: var(--dp-offwhite);
        min-height: 100%;
        padding: 0;
        color: var(--dp-brown);
    }

    .sim-detail-panel {
        max-width: 1180px;
        margin: 0 auto;
        background: transparent;
    }

    .sim-detail-breadcrumb {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 14px;
        color: var(--dp-taupe);
        font-size: 12px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .sim-detail-breadcrumb .left {
        font-weight: 700;
        color: var(--dp-brown);
    }

    .sim-detail-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 20px;
        margin-bottom: 18px;
    }

    .sim-detail-header h1 {
        margin: 0;
        font-size: 44px;
        line-height: 1.08;
        letter-spacing: -0.04em;
        font-weight: 800;
        color: var(--dp-brown-deep);
        font-family: Georgia, 'Times New Roman', serif;
    }

    .sim-detail-code {
        margin-top: 8px;
        font-size: 14px;
        color: var(--dp-taupe);
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .sim-detail-code strong {
        font-weight: 700;
        color: var(--dp-brown);
    }

    .sim-detail-status-btn {
        border: 1px solid var(--dp-border);
        background: var(--dp-offwhite);
        color: var(--dp-brown);
        border-radius: 9px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
    }

    .sim-detail-status-btn:hover {
        background: var(--dp-beige);
    }

    .sim-detail-summary {
        display: grid;
        grid-template-columns: repeat(4, minmax(180px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
        background: #ffffff;
        border: 1px solid rgba(74, 61, 54, 0.18);
        border-radius: 16px;
        padding: 18px 20px;
    }

    .sim-detail-metric {
        padding: 4px 0;
    }

    .sim-detail-label {
        font-size: 11px;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: var(--dp-taupe);
        margin-bottom: 8px;
        font-weight: 700;
    }

    .sim-detail-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 10px;
        border-radius: 999px;
        background: var(--dp-green-light);
        color: var(--dp-green);
        font-weight: 700;
        font-size: 12px;
        border: 1px solid var(--dp-green-pale);
    }

    .sim-detail-value {
        font-size: 16px;
        font-weight: 700;
        color: var(--dp-brown-deep);
    }

    .sim-detail-progress {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 2px;
    }

    .sim-detail-progress-bar {
        flex: 1;
        height: 10px;
        background: var(--dp-beige);
        border-radius: 999px;
        overflow: hidden;
    }

    .sim-detail-progress-bar span {
        display: block;
        height: 100%;
        width: 40%; /* <--- UBAH INI JIKA MAU DINAMIS: {{ $milestone ?? 40 }}% */
        background: var(--dp-green); /* Hijau elegan */
        border-radius: 999px;
    }

    .sim-detail-tabs {
        display: flex;
        align-items: center;
        gap: 20px;
        border-bottom: 1px solid var(--dp-border-light);
        margin-bottom: 24px;
    }

    .sim-detail-tab {
        padding: 14px 8px 12px;
        border: none;
        background: transparent;
        color: var(--dp-taupe);
        font-weight: 600;
        cursor: pointer;
        position: relative;
        font-size: 14px;
    }

    .sim-detail-tab.active {
        color: var(--dp-brown-deep);
        font-weight: 700;
    }

    .sim-detail-tab.active::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 2px;
        background: var(--dp-brown-deep);
        border-radius: 2px;
    }

    .sim-detail-content {
        display: grid;
        grid-template-columns: minmax(0, 2.1fr) minmax(260px, 0.9fr);
        gap: 20px;
    }

    .sim-detail-main,
    .sim-detail-side {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .sim-detail-card {
        background: #ffffff;
        border: 1px solid rgba(74, 61, 54, 0.18);
        border-radius: 16px;
        padding: 20px 22px 18px;
    }

    .sim-detail-card-title {
        font-size: 12px;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        color: var(--dp-taupe);
        margin-bottom: 16px;
        font-weight: 700;
    }

    .sim-detail-project-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .sim-detail-project-name {
        font-size: 31px;
        line-height: 1.2;
        font-weight: 800;
        color: var(--dp-brown-deep);
        margin-bottom: 14px;
    }

    .sim-detail-copy {
        font-size: 14px;
        line-height: 1.7;
        color: var(--dp-brown);
    }

    .sim-detail-subitem {
        margin-bottom: 18px;
    }

    .sim-detail-subitem:last-child {
        margin-bottom: 0;
    }

    .sim-detail-side-box {
        background: #ffffff;
        border: 1px solid rgba(74, 61, 54, 0.18);
        border-radius: 16px;
        padding: 20px 20px 18px;
    }

    .sim-detail-next-date {
        font-size: 34px;
        line-height: 1.2;
        font-weight: 800;
        color: var(--dp-brown-deep);
        margin-bottom: 10px;
    }

    .sim-detail-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: var(--dp-brown-deep);
        color: var(--dp-offwhite);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 14px;
        flex-shrink: 0;
    }

    .sim-detail-dosen-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }

    .sim-detail-dosen-name {
        font-size: 18px;
        font-weight: 800;
        color: var(--dp-brown-deep);
    }

    .sim-detail-dosen-matkul {
        font-size: 12px;
        color: var(--dp-taupe);
    }

    .sim-detail-tab-panel {
        display: none;
    }

    .sim-detail-tab-panel.active {
        display: block;
    }

    .sim-detail-member-box {
        background: #ffffff;
        border: 1px solid rgba(74, 61, 54, 0.18);
        border-radius: 16px;
        padding: 18px 20px 16px;
    }

    .sim-detail-member-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 16px;
    }

    .sim-detail-member-title {
        font-size: 18px;
        font-weight: 800;
        color: var(--dp-brown-deep);
        margin: 0;
        font-family: Georgia, 'Times New Roman', serif;
    }

    .sim-detail-add-btn {
        border: 1px solid var(--dp-border);
        background: var(--dp-green);
        color: var(--dp-offwhite);
        border-radius: 9px;
        padding: 8px 14px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
    }

    .sim-detail-add-btn:hover {
        background: var(--dp-green-pale);
        color: var(--dp-green);
    }

    .sim-detail-table-wrap {
        overflow: hidden;
        border: 1px solid transparent;
        border-radius: 0;
        background: transparent;
    }

    .sim-detail-table {
        width: 100%;
        border-collapse: collapse;
        background: transparent;
    }

    .sim-detail-table thead th {
        background: var(--dp-ivory);
        color: var(--dp-taupe);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-size: 11px;
        text-align: left;
        padding: 13px 14px;
        border-bottom: 1px solid var(--dp-border);
    }

    .sim-detail-table tbody td {
        padding: 14px;
        border-bottom: 1px solid var(--dp-border-light);
        color: var(--dp-brown);
        font-size: 14px;
        vertical-align: middle;
    }

    .sim-detail-table tbody tr:last-child td {
        border-bottom: none;
    }

    .sim-detail-milestone-box {
        background: #ffffff;
        border: 1px solid rgba(74, 61, 54, 0.18);
        border-radius: 16px;
        padding: 18px 20px 16px;
    }

    .sim-detail-milestone-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 14px;
    }

    .sim-detail-milestone-title {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        color: var(--dp-brown-deep);
        font-family: Georgia, 'Times New Roman', serif;
    }

    .sim-detail-milestone-summary {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 12px;
        color: var(--dp-taupe);
        white-space: nowrap;
    }

    .sim-detail-milestone-progress-wrap {
        margin-top: 14px;
        margin-bottom: 18px;
    }

    .sim-detail-milestone-progress-label {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
        font-weight: 800;
        color: var(--dp-brown-deep);
        font-size: 16px;
    }

    .sim-detail-milestone-progress-bar {
        width: 100%;
        height: 10px;
        background: var(--dp-beige);
        border-radius: 999px;
        overflow: hidden;
        position: relative;
    }

    .sim-detail-milestone-progress-bar span {
        display: block;
        height: 100%;
        width: 60%;
        background: var(--dp-ochre); /* Warna ochre/gold untuk aksen milestone */
        border-radius: 999px;
    }

    .sim-detail-milestone-table-wrap {
        overflow: hidden;
        border: 1px solid transparent;
        border-radius: 0;
        margin-top: 14px;
        background: transparent;
    }

    .sim-detail-milestone-table {
        width: 100%;
        border-collapse: collapse;
        background: transparent;
    }

    .sim-detail-milestone-table thead th {
        background: var(--dp-ivory);
        color: var(--dp-taupe);
        text-transform: uppercase;
        letter-spacing: 0.08em;
        font-size: 11px;
        text-align: left;
        padding: 13px 14px;
        border-bottom: 1px solid var(--dp-border);
    }

    .sim-detail-milestone-table tbody td {
        padding: 14px;
        border-bottom: 1px solid var(--dp-border-light);
        color: var(--dp-brown);
        font-size: 14px;
        vertical-align: middle;
    }

    .sim-detail-milestone-table tbody tr:last-child td {
        border-bottom: none;
    }

    .sim-detail-status-chip {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid var(--dp-green-light);
        background: var(--dp-green-pale);
        color: var(--dp-green);
    }

    .sim-detail-status-chip--pending {
        background: #FBF4E6;
        color: var(--dp-ochre);
        border-color: var(--dp-gold);
    }

    .sim-detail-role {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 8px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        border: 1px solid var(--dp-border);
        background: var(--dp-beige);
        color: var(--dp-brown);
    }

    .sim-detail-role.ketua {
        background: var(--dp-green-pale);
        color: var(--dp-green);
        border-color: var(--dp-green-light);
    }

    .sim-detail-role.anggota {
        background: var(--dp-ivory);
        color: var(--dp-taupe);
        border-color: var(--dp-border-light);
    }

    .sim-detail-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        white-space: nowrap;
    }

    .sim-detail-action-link {
        color: var(--dp-ochre);
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .sim-detail-action-link:hover {
        text-decoration: underline;
    }

    /* Modal Styles */
    .sim-status-modal-backdrop, .sim-anggota-modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(45, 38, 33, 0.6); /* Overlay coklat transparan */
        backdrop-filter: blur(3px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 999;
        padding: 20px;
    }

    .sim-status-modal-backdrop.open, .sim-anggota-modal-backdrop.open {
        display: flex;
    }

    .sim-status-modal, .sim-anggota-modal {
        width: min(620px, calc(100vw - 40px));
        background: var(--dp-ivory);
        border: 1px solid var(--dp-border);
        border-radius: 14px;
        box-shadow: 0 20px 40px rgba(38, 30, 25, 0.2);
        overflow: hidden;
    }

    .sim-status-modal-header, .sim-anggota-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 18px 20px 14px;
        border-bottom: 1px solid var(--dp-border-light);
    }

    .sim-status-modal-title, .sim-anggota-modal-title {
        margin: 0;
        font-size: 20px;
        font-weight: 800;
        color: var(--dp-brown-deep);
        font-family: Georgia, 'Times New Roman', serif;
    }

    .sim-status-modal-close, .sim-anggota-modal-close {
        border: none;
        background: transparent;
        color: var(--dp-taupe);
        font-size: 28px;
        line-height: 1;
        cursor: pointer;
    }

    .sim-status-modal-body, .sim-anggota-modal-body {
        padding: 18px 20px 10px;
    }

    .sim-status-modal-panel, .sim-anggota-panel {
        background: var(--dp-offwhite);
        border: 1px solid var(--dp-border-light);
        border-radius: 12px;
        padding: 14px;
        margin-bottom: 18px;
    }

    .sim-status-modal-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.2fr) minmax(0, 1fr);
        gap: 14px 18px;
        align-items: stretch;
    }

    .sim-status-modal-field, .sim-anggota-field {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 0;
    }

    .sim-status-modal-label, .sim-anggota-label {
        font-size: 11px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--dp-taupe);
        font-weight: 700;
    }

    .sim-status-badge-box {
        min-height: 38px;
        display: flex;
        align-items: center;
        justify-content: flex-start;
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid var(--dp-border);
        background: var(--dp-offwhite);
        font-size: 14px;
        font-weight: 700;
        color: var(--dp-brown-deep);
    }

    .sim-status-select, .sim-anggota-select, .sim-anggota-input {
        width: 100%;
        border: 1px solid var(--dp-border);
        border-radius: 8px;
        background: var(--dp-offwhite);
        color: var(--dp-brown-deep);
        padding: 10px 12px;
        font-size: 14px;
        box-sizing: border-box;
    }

    .sim-status-note {
        margin-top: 4px;
        padding: 12px 14px;
        background: var(--dp-green-pale);
        border: 1px solid var(--dp-green-light);
        border-radius: 10px;
        color: var(--dp-green);
        font-size: 13px;
        line-height: 1.5;
    }

    .sim-status-modal-footer, .sim-anggota-footer {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        padding: 14px 20px 18px;
    }

    .sim-status-modal-btn, .sim-anggota-btn {
        border-radius: 9px;
        padding: 10px 18px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .sim-status-modal-btn--secondary, .sim-anggota-btn--secondary {
        background: transparent;
        border: 1px solid var(--dp-border);
        color: var(--dp-brown);
    }

    .sim-status-modal-btn--primary, .sim-anggota-btn--primary {
        background: var(--dp-green);
        border: 1px solid var(--dp-green);
        color: var(--dp-offwhite);
    }

    .sim-anggota-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px 18px;
    }

    @media (max-width: 980px) {
        .sim-detail-summary,
        .sim-detail-project-grid,
        .sim-detail-content,
        .sim-anggota-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="sim-detail-page">
    <div class="sim-detail-panel">
        <div class="sim-detail-breadcrumb">
            <span class="left">SIM-PBL / ADMINISTRASI PROGRAM</span>
            <span>{{ $periode }}</span>
        </div>

        <div class="sim-detail-header">
            <div>
                <h1>{{ $projectName }}</h1>
                <div class="sim-detail-code">
                    <strong>PBL-2026-3C-{{ str_pad($group->id ?? 1, 2, '0', STR_PAD_LEFT) }}</strong>
                    <span>•</span>
                    <span>{{ $kelas }}</span>
                </div>
            </div>
            <button type="button" class="sim-detail-status-btn" onclick="openStatusModal()">Ubah Status</button>
        </div>

        <div class="sim-detail-summary">
            <div class="sim-detail-metric">
                <div class="sim-detail-label">Status Kelompok</div>
                <div class="sim-detail-badge">{{ $statusKelompok }}</div>
            </div>
            <div class="sim-detail-metric">
                <div class="sim-detail-label">Kelas</div>
                <div class="sim-detail-value">{{ $kelas }}</div>
            </div>
            <div class="sim-detail-metric">
                <div class="sim-detail-label">Dosen Pengampu Kelas</div>
                <div class="sim-detail-value">{{ $daftarPengampu->count() }} dosen</div>
            </div>
            <div class="sim-detail-metric">
                <div class="sim-detail-label">Capaian</div>
                <div class="sim-detail-progress">
                    <div class="sim-detail-progress-bar"><span></span></div>
                    <strong style="font-size:14px; color:#2d2927;">{{ $milestone }}%</strong>
                </div>
            </div>
        </div>

        <div class="sim-detail-tabs" role="tablist" aria-label="Akun kelompok">
            <button type="button" class="sim-detail-tab active" data-target="overview" role="tab" aria-selected="true">Overview</button>
            <button type="button" class="sim-detail-tab" data-target="anggota" role="tab" aria-selected="false">Anggota</button>
            <button type="button" class="sim-detail-tab" data-target="milestone" role="tab" aria-selected="false">Progress/Milestone</button>
        </div>

        <div id="overview" class="sim-detail-tab-panel active" role="tabpanel">
            <div class="sim-detail-content">
                <div class="sim-detail-main">
                    <section class="sim-detail-card">
                        <div class="sim-detail-card-title">Informasi Proyek</div>
                        <div class="sim-detail-project-grid">
                            <div>
                                <div class="sim-detail-label" style="margin-bottom:8px;">Nama Proyek</div>
                                <div class="sim-detail-project-name">{{ $projectName }}</div>
                                <div class="sim-detail-copy">{{ $projectTitle }}</div>
                            </div>
                            <div>
                                <div class="sim-detail-subitem">
                                    <div class="sim-detail-label">Tanggal Pengajuan</div>
                                    <div class="sim-detail-value">{{ now()->subDays(20)->translatedFormat('d F Y') }}</div>
                                </div>
                                <div class="sim-detail-subitem">
                                    <div class="sim-detail-label">Status Proposal</div>
                                    <div class="sim-detail-value">Proposal disetujui</div>
                                </div>
                                <div class="sim-detail-subitem">
                                    <div class="sim-detail-label">Dokumen</div>
                                    <div class="sim-detail-value">4 file proposal</div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="sim-detail-card">
                        <div class="sim-detail-card-title">Aktivitas Terkini</div>
                        <div style="display:flex; flex-direction:column; gap:18px;">
                            @foreach([
                                ['date' => now()->subDays(9)->translatedFormat('d F Y'), 'text' => 'Revisi proposal dan persetujuan dokumen final.'],
                                ['date' => now()->subDays(4)->translatedFormat('d F Y'), 'text' => 'Progress milestone 1 berhasil diselesaikan.'],
                                ['date' => now()->subDays(1)->translatedFormat('d F Y'), 'text' => 'Tim menambahkan pembaruan data perangkat laboratorium.']
                            ] as $activity)
                                <div style="display:flex; align-items:flex-start; gap:12px;">
                                    <div style="width:10px; height:10px; background:#2d2a28; border-radius:50%; margin-top:7px;"></div>
                                    <div>
                                        <div style="font-weight:700; color:#2d2827;">{{ $activity['date'] }}</div>
                                        <div style="color:#4d4845;">{{ $activity['text'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>
                </div>

                <div class="sim-detail-side">
                    <aside class="sim-detail-side-box">
                        <div class="sim-detail-label">Tanggal Berikutnya</div>
                        <div class="sim-detail-next-date">{{ $nextDate }}</div>
                        <div style="font-size:14px; color:#4d4743;">Implementasi &amp; pengujian</div>
                        <div style="margin-top:14px; font-size:13px; color:#6f6a66; line-height:1.6;">Progress minggu ini diperkirakan mencapai {{ $milestone }}% dengan penjadwalan milestone yang sudah terverifikasi.</div>
                    </aside>

                    <aside class="sim-detail-side-box">
                        <div class="sim-detail-label">Dosen Pengampu Kelas</div>
                        @forelse($daftarPengampu as $pengampu)
                            <div class="sim-detail-dosen-wrap">
                                <div class="sim-detail-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($pengampu->dosen->nama, 0, 2)) }}</div>
                                <div>
                                    <div class="sim-detail-dosen-name">{{ $pengampu->dosen->nama }}</div>
                                    <div class="sim-detail-dosen-matkul">{{ $pengampu->mataKuliah->nama_matkul }}</div>
                                </div>
                            </div>
                        @empty
                            <p>Belum ada dosen pengampu yang ditugaskan ke kelas ini.</p>
                        @endforelse
                    </aside>
                </div>
            </div>
        </div>

        <div id="anggota" class="sim-detail-tab-panel" role="tabpanel">
            <div class="sim-detail-member-box">
                <div class="sim-detail-member-header">
                    <h2 class="sim-detail-member-title">Anggota Kelompok</h2>
                    <button type="button" class="sim-detail-add-btn" onclick="openAnggotaModal()">+ Tambah Anggota</button>
                </div>

                <div class="sim-detail-table-wrap">
                    <table class="sim-detail-table">
                        <thead>
                            <tr>
                                <th style="width: 30%;">Nama Mahasiswa</th>
                                <th style="width: 14%;">NIM</th>
                                <th style="width: 12%;">Kelas</th>
                                <th style="width: 18%;">Peran</th>
                                <th style="width: 26%;">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($members as $anggota)
                                @php
                                    $mahasiswa = $anggota->mahasiswa;
                                @endphp
                                <tr>
                                    <td>{{ $mahasiswa?->nama ?? 'Mahasiswa' }}</td>
                                    <td>{{ $mahasiswa?->nim ?? '-' }}</td>
                                    <td>{{ $kelas }}</td>
                                    <td>
                                        <span class="sim-detail-role {{ strtolower($anggota->role ?? 'anggota') == 'ketua' ? 'ketua' : 'anggota' }}">
                                            {{ strtolower($anggota->role ?? 'anggota') == 'ketua' ? 'Ketua' : 'Anggota' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="sim-detail-actions">
                                            <a href="#" class="sim-detail-action-link">Edit</a>
                                            <a href="#" class="sim-detail-action-link">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding: 18px 14px; color: #635d59; text-align: center;">Belum ada anggota dalam kelompok ini.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div id="milestone" class="sim-detail-tab-panel" role="tabpanel">
            <div class="sim-detail-milestone-box">
                <div class="sim-detail-milestone-top">
                    <h2 class="sim-detail-milestone-title">Progress milestone kelompok</h2>
                    <div class="sim-detail-milestone-summary">
                        <span>3 dari 5 milestone</span>
                        <span>•</span>
                        <span>60% selesai</span>
                    </div>
                </div>

                <div class="sim-detail-milestone-progress-wrap">
                    <div class="sim-detail-milestone-progress-label">
                        <span>60% tercapai</span>
                    </div>
                    <div class="sim-detail-milestone-progress-bar">
                        <span></span>
                    </div>
                </div>

                <div class="sim-detail-milestone-table-wrap">
                    <table class="sim-detail-milestone-table">
                        <thead>
                            <tr>
                                <th style="width: 22%;">Milestone Global</th>
                                <th style="width: 14%;">Tanggal Global</th>
                                <th style="width: 18%;">Penyelesaian Kelompok</th>
                                <th style="width: 18%;">Bukti / Catatan</th>
                                <th style="width: 14%;">Status</th>
                                <th style="width: 14%;">Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $milestones = [
                                    ['name' => 'Pemenuhan tim & tonik', 'date' => '11 Sep 2026', 'progress' => 'Selesai', 'bukti' => 'Dokumen tim & topik', 'status' => 'Selesai', 'note' => 'Tepat waktu'],
                                    ['name' => 'Proposal & persetujuan mitra', 'date' => '16 Okt 2026', 'progress' => 'Selesai', 'bukti' => 'Proposal final', 'status' => 'Selesai', 'note' => 'Tepat waktu'],
                                    ['name' => 'Prototipe 1 & awal', 'date' => '9 Nov 2026', 'progress' => 'Selesai', 'bukti' => 'Catatan progress', 'status' => 'Selesai', 'note' => 'Tepat waktu'],
                                    ['name' => 'Implementasi & pengujian', 'date' => '4 Des 2026', 'progress' => 'Belum selesai', 'bukti' => 'Belum ada bukti', 'status' => 'Pending', 'note' => 'Belum waktunya'],
                                    ['name' => 'Presentasi & laporan akhir', 'date' => '8 Jan 2027', 'progress' => 'Belum selesai', 'bukti' => 'Belum ada bukti', 'status' => 'Pending', 'note' => 'Belum waktunya'],
                                ];
                            @endphp
                            @foreach ($milestones as $row)
                                <tr>
                                    <td>
                                        <div style="font-weight:700; color:#2d2927;">{{ $row['name'] }}</div>
                                        <div style="font-size:12px; color:#605a56; margin-top:4px;">{{ $row['date'] }}</div>
                                    </td>
                                    <td>{{ $row['date'] }}</td>
                                    <td>{{ $row['progress'] }}</td>
                                    <td>{{ $row['bukti'] }}</td>
                                    <td>
                                        <span class="sim-detail-status-chip {{ $row['status'] === 'Pending' ? 'sim-detail-status-chip--pending' : '' }}">
                                            {{ $row['status'] }}
                                        </span>
                                    </td>
                                    <td>{{ $row['note'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="anggotaModal" class="sim-anggota-modal-backdrop" aria-hidden="true">
    <div class="sim-anggota-modal" role="dialog" aria-modal="true" aria-labelledby="anggotaModalTitle">
        <div class="sim-anggota-modal-header">
            <h3 id="anggotaModalTitle" class="sim-anggota-modal-title">Tambah Anggota</h3>
            <button type="button" class="sim-anggota-modal-close" aria-label="Tutup" onclick="closeAnggotaModal()">×</button>
        </div>

        <form method="POST" action="{{ route('koordinator.kelompok.anggota.store', $kelompok->id) }}">
            @csrf
            <div class="sim-anggota-modal-body">
                <div class="sim-anggota-panel">
                    <div style="font-size:12px; letter-spacing:0.08em; text-transform:uppercase; color:#6a625d; font-weight:700; margin-bottom:8px;">Kapasitas Kelompok</div>
                    <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; color:#2d2927; font-size:14px; font-weight:600;">
                        <span>{{ $members->count() }}/4 anggota</span>
                        <span style="color:#6d6560; font-size:12px;">Maksimal 4 anggota</span>
                    </div>
                </div>

                <div class="sim-anggota-row">
                    <div class="sim-anggota-field">
                        <label for="mahasiswa_id" class="sim-anggota-label">Pilih Mahasiswa</label>
                        <select id="mahasiswa_id" name="mahasiswa_id" class="sim-anggota-select" required>
                            <option value="">-- Pilih mahasiswa --</option>
                            @foreach($mahasiswaList ?? collect() as $mahasiswa)
                                <option value="{{ $mahasiswa->id }}">{{ $mahasiswa->nama }} • {{ $mahasiswa->nim }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sim-anggota-field">
                        <label for="role_label" class="sim-anggota-label">Peran</label>
                        <select id="role_label" name="role_label" class="sim-anggota-select">
                            <option value="Anggota">Anggota</option>
                            <option value="Ketua">Ketua</option>
                        </select>
                    </div>
                </div>

                @if ($errors->any())
                    <div style="margin-top: 16px; background: #fbeae8; border: 1px solid #efc4bd; color: #8a3d34; border-radius: 8px; padding: 10px 12px; font-size: 13px;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="sim-anggota-footer">
                    <button type="button" class="sim-anggota-btn sim-anggota-btn--secondary" onclick="closeAnggotaModal()">Batal</button>
                    <button type="submit" class="sim-anggota-btn sim-anggota-btn--primary">Simpan Anggota</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div id="statusModal" class="sim-status-modal-backdrop" aria-hidden="true">
    <div class="sim-status-modal" role="dialog" aria-modal="true" aria-labelledby="statusModalTitle">
        <div class="sim-status-modal-header">
            <h2 id="statusModalTitle" class="sim-status-modal-title">Konfirmasi Ubah Status</h2>
            <button type="button" class="sim-status-modal-close" onclick="closeStatusModal()" aria-label="Tutup">×</button>
        </div>

        <div class="sim-status-modal-body">
            <div class="sim-status-modal-panel">
                <div class="sim-status-modal-grid">
                    <div class="sim-status-modal-field">
                        <div class="sim-status-modal-label">Kelompok</div>
                        <div class="sim-status-badge-box">{{ $projectName }}</div>
                    </div>
                    <div class="sim-status-modal-field">
                        <div class="sim-status-modal-label">Status saat ini</div>
                        <div class="sim-status-badge-box" id="statusCurrentBadge">{{ $statusKelompok }}</div>
                    </div>
                </div>
            </div>

            <div class="sim-status-modal-field">
                <label for="statusSelect" class="sim-status-modal-label">Ubah status menjadi</label>
                <select id="statusSelect" class="sim-status-select">
                    <option value="Aktif" {{ $statusKelompok === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ $statusKelompok === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="sim-status-note">
                Periksa kembali perubahan status sebelum menyimpannya. Status yang diubah akan langsung terlihat di daftar kelompok dan halaman detail.
            </div>
        </div>

        <div class="sim-status-modal-footer">
            <button type="button" class="sim-status-modal-btn sim-status-modal-btn--secondary" onclick="closeStatusModal()">Batal</button>
            <form method="POST" action="{{ route('koordinator.kelompok.update-status', $group) }}" onsubmit="return applyStatusChange(this)">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="{{ $statusKelompok }}">
                <button type="submit" class="sim-status-modal-btn sim-status-modal-btn--primary">Ubah Status</button>
            </form>
        </div>
    </div>
</div>

<script>
    function openStatusModal() {
        const modal = document.getElementById('statusModal');
        if (modal) modal.classList.add('open');
    }

    function closeStatusModal() {
        const modal = document.getElementById('statusModal');
        if (modal) modal.classList.remove('open');
    }

    function applyStatusChange(form) {
        const select = document.getElementById('statusSelect');
        if (select.value === 'Nonaktif' && !window.confirm('Nonaktifkan kelompok ini? Anggota akan diarahkan kembali ke halaman login.')) {
            return false;
        }
        form.elements.namedItem('status').value = select.value;
        return true;
    }

    function openAnggotaModal() {
        const modal = document.getElementById('anggotaModal');
        if (modal) {
            modal.classList.add('open');
            modal.setAttribute('aria-hidden', 'false');
        }
    }

    function closeAnggotaModal() {
        const modal = document.getElementById('anggotaModal');
        if (modal) {
            modal.classList.remove('open');
            modal.setAttribute('aria-hidden', 'true');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('.sim-detail-tab');
        const panels = document.querySelectorAll('.sim-detail-tab-panel');

        tabs.forEach((tab) => {
            tab.addEventListener('click', function () {
                const target = this.dataset.target;

                tabs.forEach((item) => {
                    const isActive = item === tab;
                    item.classList.toggle('active', isActive);
                    item.setAttribute('aria-selected', isActive ? 'true' : 'false');
                });

                panels.forEach((panel) => {
                    panel.classList.toggle('active', panel.id === target);
                });
            });
        });

        const modalBackdrop = document.getElementById('anggotaModal');
        if (modalBackdrop) {
            modalBackdrop.addEventListener('click', function (event) {
                if (event.target === modalBackdrop) {
                    closeAnggotaModal();
                }
            });
        }

        const statusBackdrop = document.getElementById('statusModal');
        if (statusBackdrop) {
            statusBackdrop.addEventListener('click', function (event) {
                if (event.target === statusBackdrop) {
                    closeStatusModal();
                }
            });
        }

    });
</script>
@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            openAnggotaModal();
        });
    </script>
@endif

@endsection
