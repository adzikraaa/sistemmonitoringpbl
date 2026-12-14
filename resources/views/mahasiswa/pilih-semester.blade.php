@extends('layouts.mahasiswa-pilih-semester')

@section('title', 'Pilih Semester & Proyek PBL')
@section('meta_description', 'Pilih periode aktif untuk masuk ke ruang kerja kelompok PBL Anda.')

@section('content')
<div class="sim-ps-header">
    <h1 class="sim-ps-header__title">Pilih Semester &amp; Proyek PBL</h1>
    <p class="sim-ps-header__desc">Buka ruang kerja kelompok pada periode aktif untuk melacak milestone dan mengisi logbook.</p>
</div>

<div class="sim-ps-grid">
    <div class="sim-ps-card sim-ps-card--active">
        <div class="sim-ps-card__head">
            <div class="sim-ps-card__title-row">
                <span class="sim-ps-card__label">{{ $periodeAktif?->labelPeriode() ?? 'Tidak ada periode aktif' }}</span>
                @if($periodeAktif)
                    <span class="sim-ps-badge sim-ps-badge--active">
                        <span class="sim-ps-badge__dot"></span> PERIODE AKTIF
                    </span>
                @endif
            </div>
        </div>

        @if($kelompok)
            <div class="sim-ps-card__body">
                <p class="sim-ps-card__kelas">{{ $kelompok->kelas?->nama_kelas ?? 'Kelas belum tersedia' }}</p>
                <h2 class="sim-ps-card__project">{{ $kelompok->judul_proyek ?? $kelompok->nama_kelompok }}</h2>
                <div class="sim-ps-card__meta">
                    <div class="sim-ps-card__meta-row">
                        <span class="sim-ps-card__meta-label">Pembimbing:</span>
                        <span class="sim-ps-card__meta-val">{{ $kelompok->dosen?->nama ?? 'Belum ditetapkan' }}</span>
                    </div>
                    <div class="sim-ps-card__meta-row">
                        <span class="sim-ps-card__meta-label">Kelompok:</span>
                        <span class="sim-ps-card__meta-val">{{ $kelompok->nama_kelompok }}</span>
                    </div>
                </div>
                <div class="sim-ps-card__progress-wrap">
                    <div class="sim-ps-card__progress-row">
                        <span class="sim-ps-card__phase">Progres PBL</span>
                        <span class="sim-ps-card__pct">
                            {{ $progres['punya_data'] ? $progres['persen'].'%' : 'Belum ada data' }}
                        </span>
                    </div>
                    <div class="sim-ps-card__progress-bar">
                        <div class="sim-ps-card__progress-fill" style="width: {{ $progres['persen'] }}%"></div>
                    </div>
                </div>
            </div>
            <div class="sim-ps-card__foot">
                <a href="{{ route('mahasiswa.dashboard') }}" class="sim-ps-card__cta">Buka Ruang Kerja &rarr;</a>
            </div>
        @elseif($periodeAktif)
            <div class="sim-ps-card__body">
                <p class="sim-ps-card__kelas">Anda belum tergabung dalam kelompok pada periode ini.</p>
            </div>
        @else
            <div class="sim-ps-card__body">
                <p class="sim-ps-card__kelas">Koordinator belum mengaktifkan periode PBL.</p>
            </div>
        @endif
    </div>
</div>

{{-- Footer --}}
<footer class="sim-ps-footer">
    <span>Sistem Informasi Bisnis - Project Based Learning (SIM-PBL) © 2026. Hak Cipta Dilindungi.</span>
    <div class="sim-ps-footer__links">
        <a href="#">Panduan Pengguna</a>
        <a href="#">Kebijakan Privasi</a>
        <a href="#">Status Server: Online</a>
    </div>
</footer>

@endsection
