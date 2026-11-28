@extends('layouts.dosen')

@section('breadcrumb')
    Detail Kelompok
@endsection

@section('title', 'Detail Kelompok')

@section('content')
<div class="px-4 sm:px-8 py-6 pb-10">
    <!-- Breadcrumb & Back -->
    <div class="mb-5">
        <a href="{{ route('dosen.kelompok') }}" class="text-xs font-semibold text-[#7A5C4A] hover:text-[#2B221D] inline-flex items-center gap-1.5 transition-colors">
            &larr; Kembali ke kelompok
        </a>
    </div>

    @php
        $statusBadge = match($kelompok->status ?? 'Berjalan') {
            'Review'    => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
            'Terlambat' => 'bg-[#FDF2F2] text-[#B91C1C] border-[#FECACA]',
            'Selesai'   => 'bg-[#F3EFEA] text-[#5C534B] border-[#DED6CA]',
            default     => 'bg-[#EAF3EC] text-[#2F5C4A] border-[#C6DFC8]',
        };
        $tanggalAktivitas = $kelompok->aktivitas_terakhir ?? $kelompok->updated_at;
    @endphp

    <!-- Card Header Kelompok -->
    <div class="bg-white border border-[#E4DED5] rounded-2xl p-6 mb-6 shadow-2xs">
        <span class="text-[10px] font-bold text-[#8C7A6B] uppercase tracking-widest block">
            DETAIL KELOMPOK / {{ $kelompok->kelas->nama_kelas ?? (is_string($kelompok->kelas) ? $kelompok->kelas : '-') }}
        </span>
        <h1 class="text-2xl sm:text-3xl font-serif font-bold text-[#1F1F1F] mt-1 mb-1">
            {{ $kelompok->nama_kelompok ?? 'Kelompok' }} - {{ $kelompok->judul_proyek ?? 'Belum ada judul proyek' }}
        </h1>
        <p class="text-xs text-[#7D746D] mb-4">
            {{ $kelompok->periode?->labelPeriode() ? 'Semester '.$kelompok->periode->labelPeriode() : ('Tahun Akademik '.($tahunAkademik ?? '2026/2027')) }}
        </p>

        <div class="flex items-center gap-2.5 flex-wrap mb-6">
            <span class="inline-block border text-[11px] font-semibold px-3 py-1 rounded-md {{ $statusBadge }}">
                {{ $kelompok->status ?? 'Berjalan' }}
            </span>
            @if(!empty($pengingatTerakhir))
                <span class="inline-block border border-[#E6DEC8] bg-[#F8F5EF] text-[#6E5B3E] text-[11px] font-medium px-3 py-1 rounded-md">
                    Terakhir diingatkan: {{ $pengingatTerakhir->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                </span>
            @endif
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-5 border-t border-[#EFEAE2] text-xs">
            <div>
                <span class="text-[#8C7A6B] block mb-1">Dosen Pengampu</span>
                <span class="font-bold text-[#1F1F1F]">{{ $kelompok->dosen?->nama ?? Auth::guard('dosen')->user()?->nama ?? '-' }}</span>
            </div>
            <div>
                <span class="text-[#8C7A6B] block mb-1">Anggota kelompok</span>
                <span class="font-bold text-[#1F1F1F]">{{ $kelompok->anggotaKelompok->count() }} mahasiswa</span>
            </div>
            <div>
                <span class="text-[#8C7A6B] block mb-1">Logbook tercatat</span>
                <span class="font-bold text-[#1F1F1F]">{{ $kelompok->logbookMilestone->count() }} entri</span>
            </div>
            <div>
                <span class="text-[#8C7A6B] block mb-1">Aktivitas terakhir</span>
                <span class="font-bold text-[#1F1F1F]">{{ $tanggalAktivitas ? $tanggalAktivitas->locale('id')->translatedFormat('d M Y') : '-' }}</span>
            </div>
        </div>
    </div>

    <!-- Grid Konten Detail -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
        <!-- Card Anggota Kelompok -->
        <div class="bg-white border border-[#E4DED5] rounded-2xl p-6 shadow-2xs">
            <h2 class="font-bold text-[#1F1F1F] text-base mb-0.5">Anggota kelompok</h2>
            <p class="text-xs text-[#7D746D] mb-5">Daftar anggota yang terdaftar di sistem.</p>

            <div class="divide-y divide-[#EFEAE2]">
                @forelse($kelompok->anggotaKelompok as $anggota)
                    @php
                        $namaMhs = $anggota->mahasiswa->nama ?? 'Nama Mahasiswa';
                        $parts = explode(' ', trim($namaMhs));
                        $inisial = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : substr($parts[0], 1, 1)));
                    @endphp
                    <div class="flex items-center gap-3.5 py-3.5 first:pt-0 last:pb-0">
                        <div class="w-9 h-9 rounded-full bg-[#EAF3EC] text-[#2F5C4A] flex items-center justify-center font-bold text-xs flex-shrink-0">
                            {{ $inisial }}
                        </div>
                        <div>
                            <h4 class="font-bold text-[#1F1F1F] text-xs">{{ $namaMhs }}</h4>
                            <span class="text-[11px] text-[#7D746D]">Mahasiswa - {{ $anggota->mahasiswa->nim ?? '-' }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-[#7D746D]">Belum ada anggota terdaftar.</p>
                @endforelse
            </div>
        </div>

        <!-- Card Ringkasan Administrasi & Aktivitas -->
        <div class="bg-white border border-[#E4DED5] rounded-2xl p-6 shadow-2xs">
            <h2 class="font-bold text-[#1F1F1F] text-base mb-0.5">Ringkasan administrasi &amp; aktivitas</h2>
            <p class="text-xs text-[#7D746D] mb-5">Status berdasarkan data yang tercatat.</p>

            @php
                $hasActivity = $proposal || $logbookList->isNotEmpty() || $pengumpulanMilestone->isNotEmpty();
            @endphp

            @if($hasActivity)
                <div class="space-y-4 text-xs mb-6">
                    {{-- 1. Proposal Proyek (Hanya tampil jika ada data proposal) --}}
                    @if($proposal)
                        @php
                            $proposalStatus = $proposal->status ?? 'Menunggu Review';
                            $proposalBadge = match(strtolower($proposalStatus)) {
                                'disetujui' => 'bg-[#EAF3EC] text-[#2F5C4A]',
                                'revisi'    => 'bg-[#FDF2F2] text-[#B91C1C]',
                                default     => 'bg-[#FFF7ED] text-[#C2410C]',
                            };
                            $proposalIcon = strtolower($proposalStatus) === 'disetujui' ? '✓' : '📄';
                        @endphp
                        <div class="flex items-start justify-between gap-3 pb-4 border-b border-[#EFEAE2]">
                            <div class="flex gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-[#EAF3EC] text-[#2F5C4A] flex items-center justify-center font-bold flex-shrink-0 text-xs">
                                    {{ $proposalIcon }}
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-[#1F1F1F]">Proposal proyek</h4>
                                    <p class="text-[#7D746D] text-[11px] mt-0.5 truncate" title="{{ $proposal->judul }}">
                                        {{ $proposal->judul }}
                                    </p>
                                    <span class="text-[10px] text-[#8C7A6B] block mt-0.5">
                                        Diajukan: {{ $proposal->tanggal_pengajuan ? $proposal->tanggal_pengajuan->locale('id')->translatedFormat('d M Y') : ($proposal->created_at ? $proposal->created_at->locale('id')->translatedFormat('d M Y') : '-') }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold block mb-1 {{ $proposalBadge }}">
                                    {{ $proposalStatus }}
                                </span>
                                <a href="{{ route('dosen.laporan-aktivitas.proposal', $proposal->id) }}" class="text-[11px] font-semibold text-[#2F5C4A] hover:underline inline-flex items-center gap-0.5">
                                    Periksa &rarr;
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- 2. Logbook Aktivitas (Hanya tampil jika ada logbook) --}}
                    @if($logbookList->isNotEmpty())
                        @php
                            $latestLogbook = $logbookList->sortByDesc('created_at')->first();
                            $logbookStatus = $latestLogbook->status ?? 'Tersedia';
                            $logbookBadge = match(strtolower($logbookStatus)) {
                                'disetujui' => 'bg-[#EAF3EC] text-[#2F5C4A]',
                                'revisi'    => 'bg-[#FDF2F2] text-[#B91C1C]',
                                default     => 'bg-[#EAF3EC] text-[#2F5C4A]',
                            };
                        @endphp
                        <div class="flex items-start justify-between gap-3 pb-4 border-b border-[#EFEAE2] last:border-b-0 last:pb-0">
                            <div class="flex gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-[#EAF3EC] text-[#2F5C4A] flex items-center justify-center font-bold flex-shrink-0">
                                    &#9711;
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-[#1F1F1F]">Logbook aktivitas</h4>
                                    <p class="text-[#7D746D] text-[11px] mt-0.5">
                                        {{ $logbookList->count() }} catatan aktivitas tersedia.
                                    </p>
                                    @if($latestLogbook)
                                        <span class="text-[10px] text-[#8C7A6B] block mt-0.5">
                                            Terakhir: {{ $latestLogbook->tanggal ? $latestLogbook->tanggal->locale('id')->translatedFormat('d M Y') : ($latestLogbook->created_at ? $latestLogbook->created_at->locale('id')->translatedFormat('d M Y') : '-') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold block mb-1 {{ $logbookBadge }}">
                                    {{ $logbookList->count() }} Entri
                                </span>
                                <a href="{{ route('dosen.laporan-aktivitas') }}" class="text-[11px] font-semibold text-[#2F5C4A] hover:underline inline-flex items-center gap-0.5">
                                    Lihat Logbook &rarr;
                                </a>
                            </div>
                        </div>
                    @endif

                    {{-- 3. Pengumpulan Laporan Milestone / Bukti Pekerjaan --}}
                    @if($pengumpulanMilestone->isNotEmpty())
                        @php
                            $latestMilestoneSub = $pengumpulanMilestone->first();
                            $mNama = $latestMilestoneSub->milestone?->judul
                                ?? $latestMilestoneSub->milestone?->nama_milestone
                                ?? ('Milestone ' . ($latestMilestoneSub->milestone?->urutan ?? $latestMilestoneSub->milestone_id));
                            $subStatus = $latestMilestoneSub->status ?? 'Terkirim';
                            $subBadge = match(strtolower($subStatus)) {
                                'disetujui' => 'bg-[#EAF3EC] text-[#2F5C4A]',
                                'revisi'    => 'bg-[#FDF2F2] text-[#B91C1C]',
                                default     => 'bg-[#FFF7ED] text-[#C2410C]',
                            };
                        @endphp
                        <div class="flex items-start justify-between gap-3 pb-4 border-b border-[#EFEAE2] last:border-b-0 last:pb-0">
                            <div class="flex gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-[#FFF7ED] text-[#C2410C] flex items-center justify-center font-bold flex-shrink-0">
                                    &#8599;
                                </div>
                                <div class="min-w-0">
                                    <h4 class="font-bold text-[#1F1F1F]">Laporan Milestone (Bukti Pekerjaan)</h4>
                                    <p class="text-[#7D746D] text-[11px] mt-0.5">
                                        {{ $pengumpulanMilestone->count() }} berkas dikumpulkan ({{ $mNama }})
                                    </p>
                                    <span class="text-[10px] text-[#8C7A6B] block mt-0.5">
                                        Terakhir: {{ $latestMilestoneSub->created_at ? $latestMilestoneSub->created_at->locale('id')->translatedFormat('d M Y') : '-' }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold block mb-1 {{ $subBadge }}">
                                    {{ $subStatus }}
                                </span>
                                <a href="{{ route('dosen.laporan-aktivitas.milestone', [$kelompok->id, $latestMilestoneSub->milestone_id]) }}" class="text-[11px] font-semibold text-[#2F5C4A] hover:underline inline-flex items-center gap-0.5">
                                    Tinjau &rarr;
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            @else
                <div class="py-8 text-center text-xs text-[#7D746D] border border-dashed border-[#E4DED5] rounded-xl bg-[#FBF9F5] mb-6">
                    <p class="font-semibold text-[#1F1F1F] mb-1">Belum ada administrasi atau aktivitas</p>
                    <p class="text-[11px] text-[#8C7A6B]">Kelompok ini belum mengirimkan proposal, logbook, maupun laporan milestone.</p>
                </div>
            @endif

            <a href="{{ route('dosen.laporan-aktivitas') }}"
            class="block w-full text-center py-2.5 bg-white border border-[#CFC7BC] hover:bg-[#FBF9F5] text-[#1F1F1F] text-xs font-semibold rounded-xl transition-colors">
                Buka Laporan Aktivitas
            </a>
        </div>
    </div>
</div>
@endsection