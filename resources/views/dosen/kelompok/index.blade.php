@extends('layouts.dosen')

@php
    /** @var \Illuminate\Pagination\LengthAwarePaginator<\App\Models\Kelompok> $kelompokList */
    /** @var \Illuminate\Support\Collection<int, string>|array<string> $daftarKelas */
    /** @var int|null $totalTerdaftar */
@endphp

@section('title', 'Kelompok Bimbingan')

@section('breadcrumb')
    Kelompok
@endsection

@section('content')

{{-- Page Header (Standar SIM-PBL rata kiri sejajar breadcrumb) --}}
<div class="sim-page-header" style="display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px;">
    <div class="sim-page-header__left">
        <p class="sim-page-header__eyebrow">RUANG DOSEN &bull; KELOMPOK</p>
        <h1 class="sim-page-header__title">Kelompok bimbingan</h1>
        <p class="sim-page-header__desc">
            Pantau perkembangan proyek dari kelompok yang kamu dampingi.
        </p>
    </div>

    <div>
        <span class="inline-flex items-center gap-2 bg-white text-[#4A433D] text-xs font-medium px-3.5 py-1.5 rounded-full border border-[#E4DED5]">
            <span class="w-2 h-2 rounded-full bg-[#2F5C4A]"></span>
            {{ $totalTerdaftar ?? $kelompokList->total() }} Kelompok Terdaftar
        </span>
    </div>
</div>

{{-- Main Content Wrap (Standar SIM-PBL) --}}
<div class="px-4 sm:px-8 pb-10">

    {{-- Flash Alert Sukses Kirim Pengingat (Standar Laravel Session) --}}
    @if(session('success'))
        <div class="mb-5 bg-[#EAF3EC] border border-[#C6DFC8] text-[#2F5C4A] px-4 py-3 rounded-xl text-xs font-medium flex items-center justify-between gap-2.5">
            <div class="flex items-center gap-2.5">
                <span class="font-bold">✓</span>
                <span>{{ session('success') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-[#2F5C4A] hover:text-[#1F1F1F] font-bold">&times;</button>
        </div>
    @endif

    {{-- Flash Alert Error Validasi --}}
    @if($errors->any())
        <div class="mb-5 bg-[#FDF2F2] border border-[#FECACA] text-[#B91C1C] px-4 py-3 rounded-xl text-xs">
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tab Navigasi -->
    <div class="border-b border-[#E4DED5] mb-6">
        <div class="inline-block pb-3 border-b-2 border-[#2F5C4A] text-sm font-semibold text-[#1F1F1F]">
            Semua kelompok ({{ $kelompokList->total() }})
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <form id="filterKelompokForm" method="GET" action="{{ route('dosen.kelompok') }}" class="mb-6">
        <div class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
            <!-- Input Search -->
            <div class="relative w-full md:w-1/2">
                <span class="absolute inset-y-0 left-3.5 flex items-center pointer-events-none text-[#8C7A6B]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </span>
                <input id="searchKelompokInput"
                       type="text"
                       name="search"
                       value="{{ request('search') }}"
                       autocomplete="off"
                       placeholder="Cari nama kelompok, proyek, atau anggota..."
                       class="w-full pl-10 pr-8 py-2.5 bg-white border border-[#E4DED5] rounded-xl text-xs text-[#1F1F1F] placeholder-[#9C9288] focus:outline-none focus:border-[#2F5C4A]">
                @if(request('search'))
                    <a href="{{ route('dosen.kelompok', request()->except('search', 'page')) }}"
                       class="absolute inset-y-0 right-3 flex items-center text-[#8C7A6B] hover:text-[#1F1F1F] text-base font-bold"
                       title="Reset pencarian">&times;</a>
                @endif
            </div>

            <!-- Select Filters -->
            @php
                $aktifKelasFilter = $selectedKelas ?? request('kelas', '');
            @endphp
            <div class="flex items-center gap-3 flex-wrap">
                <select name="kelas" onchange="this.form.submit()" class="bg-white border border-[#E4DED5] text-[#1F1F1F] text-xs font-medium rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-[#2F5C4A] cursor-pointer">
                    <option value="">Semua Kelas</option>
                    @foreach(($daftarKelas ?? []) as $kls)
                        <option value="{{ $kls }}" {{ $aktifKelasFilter === $kls ? 'selected' : '' }}>{{ $kls }}</option>
                    @endforeach
                </select>

                <select name="status" onchange="this.form.submit()" class="bg-white border border-[#E4DED5] text-[#1F1F1F] text-xs font-medium rounded-xl px-3.5 py-2.5 focus:outline-none focus:border-[#2F5C4A] cursor-pointer">
                    <option value="">Semua status</option>
                    <option value="Berjalan" {{ request('status') == 'Berjalan' ? 'selected' : '' }}>Berjalan</option>
                    <option value="Review" {{ request('status') == 'Review' ? 'selected' : '' }}>Review</option>
                    <option value="Terlambat" {{ request('status') == 'Terlambat' ? 'selected' : '' }}>Terlambat</option>
                </select>
            </div>
        </div>
    </form>

    <!-- Grid List Kelompok -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        @forelse($kelompokList as $item)
            @php
                $namaKelas = is_object($item->kelas) ? ($item->kelas->nama_kelas ?? null) : $item->kelas;
                $statusClass = match($item->status ?? 'Berjalan') {
                    'Review'    => 'bg-[#FFF7ED] text-[#C2410C] border-[#FED7AA]',
                    'Terlambat' => 'bg-[#FDF2F2] text-[#B91C1C] border-[#FECACA]',
                    'Selesai'   => 'bg-[#F3EFEA] text-[#5C534B] border-[#DED6CA]',
                    default     => 'bg-[#EAF3EC] text-[#2F5C4A] border-[#C6DFC8]',
                };
                $tanggalAktivitas = $item->aktivitas_terakhir ?? $item->updated_at;
            @endphp

            <div class="bg-white border border-[#E4DED5] rounded-2xl p-6 shadow-2xs hover:shadow-md transition-shadow flex flex-col justify-between">
                <div>
                    <!-- Header Kartu -->
                    <div class="flex items-start justify-between gap-3 mb-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-[#EAF3EC] text-[#2F5C4A] flex items-center justify-center flex-shrink-0">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h3 class="font-bold text-[#1F1F1F] text-base leading-snug">{{ $item->nama_kelompok ?? 'Kelompok' }}</h3>
                                    @if($namaKelas)
                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-[#F5F1EB] text-[#6E5B3E]">
                                            {{ $namaKelas }}
                                        </span>
                                    @endif
                                </div>
                                <p class="text-xs text-[#7D746D] mt-0.5">{{ $item->judul_proyek ?? 'Belum ada judul proyek' }}</p>
                            </div>
                        </div>

                        <span class="text-[11px] font-semibold px-3 py-1 rounded-full border flex-shrink-0 {{ $statusClass }}">
                            {{ $item->status ?? 'Berjalan' }}
                        </span>
                    </div>

                    <!-- Info Grid 3 Kolom -->
                    <div class="bg-[#FBF9F5] border border-[#EFEAE2] rounded-xl p-3.5 grid grid-cols-3 gap-2 text-xs mb-4">
                        <div>
                            <span class="text-[#8C7A6B] text-[11px] block mb-0.5">Anggota</span>
                            <span class="font-bold text-[#1F1F1F]">{{ $item->anggotaKelompok->count() }} mahasiswa</span>
                        </div>
                        <div>
                            <span class="text-[#8C7A6B] text-[11px] block mb-0.5">Catatan logbook</span>
                            <span class="font-bold text-[#1F1F1F]">{{ $item->logbookMilestone->count() }} catatan</span>
                        </div>
                        <div>
                            <span class="text-[#8C7A6B] text-[11px] block mb-0.5">Aktivitas terakhir</span>
                            <span class="font-bold text-[#1F1F1F]">{{ $tanggalAktivitas ? $tanggalAktivitas->locale('id')->translatedFormat('d M Y') : '-' }}</span>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mb-4">
                        <div class="flex justify-between text-xs mb-1.5">
                            <span class="text-[#7D746D]">Ringkasan catatan</span>
                            <span class="font-bold text-[#1F1F1F]">{{ $item->progress ?? 0 }}%</span>
                        </div>
                        <div class="w-full bg-[#E9E1D5] rounded-full h-1.5 overflow-hidden">
                            <div class="bg-[#2F5C4A] h-1.5 rounded-full" style="width: {{ $item->progress ?? 0 }}%"></div>
                        </div>
                    </div>

                    @if($item->pengingat_terakhir)
                        <div class="mb-4 px-3 py-2 rounded-xl bg-[#F8F5EF] border border-[#E6DEC8] flex items-center justify-between gap-2 text-[11px] text-[#6E5B3E]">
                            <span>
                                <strong>Sudah diingatkan</strong> ({{ $item->jumlah_pengingat }}x)
                            </span>
                            <span class="text-[#8C7A6B]">
                                {{ $item->pengingat_terakhir->created_at?->locale('id')->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Tombol Aksi Kartu --}}
                <div class="flex items-center justify-between gap-2 pt-1">
                    <button type="button"
                            onclick="openModalPengingat(@js($item->nama_kelompok))"
                            class="inline-flex items-center justify-center px-3.5 py-2 bg-white hover:bg-[#FBF9F5] text-[#4A433D] border border-[#DED6CA] text-xs font-semibold rounded-lg transition-colors cursor-pointer">
                        {{ $item->pengingat_terakhir ? 'Ingatkan lagi' : 'Kirim pengingat' }}
                    </button>

                    <a href="{{ route('dosen.kelompok.show', $item->id) }}" class="inline-flex items-center justify-center px-4 py-2 bg-[#2F5C4A] hover:bg-[#234739] text-white text-xs font-semibold rounded-lg transition-colors">
                        Lihat detail &rarr;
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-1 md:col-span-2 text-center py-12 bg-white rounded-2xl border border-dashed border-[#CFC7BC]">
                <p class="text-[#7D746D] text-sm">Tidak ada kelompok bimbingan yang ditemukan.</p>
                <a href="{{ route('dosen.kelompok') }}" class="inline-block mt-2 text-xs font-semibold text-[#2F5C4A] underline">
                    Tampilkan semua kelompok
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($kelompokList->hasPages())
        <div class="mb-8">
            {{ $kelompokList->links() }}
        </div>
    @endif

    @php
        $opsiPengingat = $daftarKelompokPengingat ?? collect($kelompokList->items());
        $defaultTargetNama = $sinyalPengingat['kelompok_nama'] ?? ($opsiPengingat->first()->nama_kelompok ?? '');
    @endphp

    <!-- Alert Catatan Bimbingan Aktif (Dinamis sesuai data kelompok dosen) -->
    <div class="bg-[#2B221D] text-white p-4 sm:p-5 rounded-2xl flex items-center justify-between gap-4 flex-wrap">
        <div class="flex items-center gap-3.5">
            <div class="w-9 h-9 rounded-xl bg-[#3D312A] border border-[#52433A] flex items-center justify-center text-[#E3C184] font-bold flex-shrink-0">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
            </div>
            <div>
                <span class="text-[10px] uppercase tracking-wider text-[#B8A99A] font-bold block">CATATAN BIMBINGAN AKTIF</span>
                <p class="text-xs text-[#F3EFEA] mt-0.5">
                    @if(!empty($sinyalPengingat['judul']))
                        <strong>{{ $sinyalPengingat['judul'] }}:</strong> {{ $sinyalPengingat['pesan'] }}
                    @else
                        Belum ada kelompok bimbingan yang terdaftar pada periode ini.
                    @endif
                </p>
            </div>
        </div>
        @if($opsiPengingat->isNotEmpty())
            <button type="button" onclick="openModalPengingat(@js($defaultTargetNama))" class="bg-[#EAD4A7] hover:bg-[#DFC38B] text-[#2B221D] text-xs font-bold px-4 py-2.5 rounded-xl transition-colors flex-shrink-0 cursor-pointer">
                Kirim pengingat &rarr;
            </button>
        @endif
    </div>

    {{-- Riwayat Pengingat Bimbingan Terkirim --}}
    <div class="mt-6 bg-white border border-[#E4DED5] rounded-2xl p-5 shadow-2xs">
        <div class="flex items-center justify-between gap-2 mb-3">
            <div>
                <h2 class="font-bold text-[#1F1F1F] text-sm">Riwayat Pengingat Bimbingan</h2>
                <p class="text-xs text-[#7D746D]">Daftar pengingat progres yang telah dikirim ke kelompok mahasiswa.</p>
            </div>
            <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-[#F5F1EB] text-[#6E5B3E]">
                {{ isset($riwayatPengingat) ? $riwayatPengingat->count() : 0 }} terkirim
            </span>
        </div>

        @if(isset($riwayatPengingat) && $riwayatPengingat->isNotEmpty())
            <div class="divide-y divide-[#EFEAE2] text-xs">
                @foreach($riwayatPengingat as $riwayat)
                    <div class="py-3 first:pt-1 last:pb-0 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="min-w-0">
                            <span class="font-bold text-[#1F1F1F]">{{ $riwayat['kelompok_nama'] }}</span>
                            @if(!empty($riwayat['kelas']))
                                <span class="text-[10px] font-semibold px-2 py-0.5 rounded bg-[#F5F1EB] text-[#6E5B3E] ml-1.5">{{ $riwayat['kelas'] }}</span>
                            @endif
                            <p class="text-[#7D746D] mt-0.5">{{ $riwayat['pesan'] }}</p>
                        </div>
                        <span class="text-[11px] text-[#8C7A6B] flex-shrink-0">
                            {{ $riwayat['waktu']?->locale('id')->translatedFormat('d M Y, H:i') ?? '-' }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-xs text-[#8C7A6B] py-2">Belum ada pengingat bimbingan yang dikirim pada periode ini.</p>
        @endif
    </div>

</div>

{{-- MODAL KIRIM PENGINGAT BIMBINGAN --}}
<div id="modalPengingat" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/45 p-4">
    <div class="bg-white w-full max-w-md rounded-2xl p-6 shadow-2xl relative border border-[#E4DED5]">
        <button type="button" onclick="closeModalPengingat()" class="absolute top-4 right-4 text-[#7D746D] hover:text-[#1F1F1F] text-xl font-bold p-1 cursor-pointer">&times;</button>

        <span class="text-[10px] font-bold text-[#8C7A6B] uppercase tracking-widest block">RUANG DOSEN / NOTIFIKASI</span>
        <h2 class="text-xl font-serif font-bold text-[#1F1F1F] mt-0.5">Kirim Pengingat Bimbingan</h2>
        <p class="text-xs text-[#7D746D] mb-5">Kirim pesan tindak lanjut kepada kelompok mahasiswa terkait progres proyek.</p>

        <form action="{{ route('dosen.kelompok.pengingat') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-[#1F1F1F] mb-1.5">Kelompok Tujuan <span class="text-rose-500">*</span></label>
                <select id="selectKelompokPengingat" name="kelompok_nama" required class="w-full bg-white border border-[#CFC7BC] rounded-xl p-2.5 text-[#1F1F1F] focus:border-[#2F5C4A] outline-none">
                    @foreach($opsiPengingat as $item)
                        <option value="{{ $item->nama_kelompok }}" {{ ($item->nama_kelompok ?? '') === $defaultTargetNama ? 'selected' : '' }}>
                            {{ $item->nama_kelompok }} - {{ $item->judul_proyek }}{{ $item->pengingat_terakhir ? ' (Sudah diingatkan)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-bold text-[#1F1F1F] mb-1.5">Pesan Pengingat <span class="text-rose-500">*</span></label>
                <textarea name="pesan" rows="3" required class="w-full bg-white border border-[#CFC7BC] rounded-xl p-2.5 text-[#1F1F1F] focus:border-[#2F5C4A] outline-none">Mohon segera melengkapi dan memperbarui catatan logbook serta progres pengerjaan proyek PBL untuk ditinjau pada sesi bimbingan berikutnya.</textarea>
            </div>

            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" onclick="closeModalPengingat()" class="px-4 py-2 bg-white border border-[#CFC7BC] hover:bg-[#FBF9F5] text-[#1F1F1F] font-semibold rounded-xl cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2 bg-[#2F5C4A] hover:bg-[#234739] text-white font-semibold rounded-xl cursor-pointer">
                    Kirim Pengingat
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function openModalPengingat(targetNama) {
    const modal = document.getElementById('modalPengingat');
    const select = document.getElementById('selectKelompokPengingat');
    if (select && targetNama) {
        select.value = targetNama;
    }
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeModalPengingat() {
    const modal = document.getElementById('modalPengingat');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchKelompokInput');
    const filterForm = document.getElementById('filterKelompokForm');

    if (searchInput && filterForm) {
        if (sessionStorage.getItem('fokus_pencarian_kelompok') === '1') {
            sessionStorage.removeItem('fokus_pencarian_kelompok');
            searchInput.focus();
            const len = searchInput.value.length;
            searchInput.setSelectionRange(len, len);
        }

        let searchTimer = null;
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(function () {
                sessionStorage.setItem('fokus_pencarian_kelompok', '1');
                filterForm.submit();
            }, 400);
        });
    }
});
</script>
@endsection