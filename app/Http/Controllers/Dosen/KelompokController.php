<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Kelas;
use App\Models\Kelompok;
use App\Models\Notifikasi;
use App\Models\PengumpulanMilestone;
use App\Models\Periode;
use App\Services\ProgressService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class KelompokController extends Controller
{
    public const TIPE_RIWAYAT_PENGINGAT = 'riwayat_pengingat_kelompok';
    private function sharedViewData(): array
    {
        $dosen = Auth::guard('dosen')->user();

        return [
            'userName' => $dosen?->nama ?? 'Dosen Pengampu',
            'userNidn' => $dosen?->nidn ?? '-',
            'userRole' => 'Dosen Pengampu',
            'tahunAkademik' => Periode::query()->where('is_aktif', true)->value('tahun_akademik') ?? '2026/2027',
            'unreadDosenNotifCount' => $dosen?->notifikasi()->whereNull('dibaca_pada')->count() ?? 0,
        ];
    }

    public function index(Request $request)
    {
        /** @var Dosen|null $dosen */
        $dosen = Auth::guard('dosen')->user();
        $periode = $this->resolvePeriodeDosen();
        $kelasIdsPengampu = $dosen?->dosenPengampu()->pluck('kelas_id')->filter()->unique() ?? collect();

        $relations = [
            'kelas',
            'anggotaKelompok.mahasiswa',
            'logbookMilestone',
            'proposal',
            'pengumpulanMilestone',
        ];

        $query = Kelompok::with($relations);

        if ($periode !== null) {
            $query->where('periode_id', $periode->id);
        }

        if ($dosen !== null) {
            $query->where(function ($q) use ($dosen, $kelasIdsPengampu) {
                $q->where('dosen_id', $dosen->id);
                if ($kelasIdsPengampu->isNotEmpty()) {
                    $q->orWhereIn('kelas_id', $kelasIdsPengampu);
                }
            });
        }

        $allItems = $query->get();

        // Fallback jika belum ada kelompok yang terhubung spesifik ke dosen ini pada periode tersebut
        if ($allItems->isEmpty()) {
            $allItems = Kelompok::with($relations)
                ->when($periode !== null, fn ($q) => $q->where('periode_id', $periode->id))
                ->get();

            if ($allItems->isEmpty()) {
                $allItems = Kelompok::with($relations)->get();
            }
        }

        $progressMap = app(ProgressService::class)->untukDaftar($allItems);

        foreach ($allItems as $item) {
            $this->siapkanAtributKelompok(
                $item,
                (int) ($progressMap[$item->id]['persen'] ?? 0)
            );
        }

        $daftarKelompokPengingat = $allItems->sortBy('nama_kelompok')->values();
        $riwayatNotifikasi = $daftarKelompokPengingat->isNotEmpty()
            ? Notifikasi::query()
                ->where('penerima_type', self::TIPE_RIWAYAT_PENGINGAT)
                ->whereIn('penerima_id', $daftarKelompokPengingat->pluck('id'))
                ->when($dosen !== null, fn ($q) => $q->where('tautan', (string) $dosen->id))
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->get()
            : collect();

        $riwayatPerKelompok = $riwayatNotifikasi->groupBy(fn (Notifikasi $n) => (int) $n->penerima_id);
        foreach ($allItems as $item) {
            $grupRiwayat = $riwayatPerKelompok->get($item->id, collect());
            $item->setAttribute('pengingat_terakhir', $grupRiwayat->first());
            $item->setAttribute('jumlah_pengingat', $grupRiwayat->count());
        }

        $kelompokById = $daftarKelompokPengingat->keyBy('id');
        $riwayatPengingat = $riwayatNotifikasi->take(5)->map(function (Notifikasi $notif) use ($kelompokById): array {
            /** @var Kelompok|null $kelompok */
            $kelompok = $kelompokById->get((int) $notif->penerima_id);
            $namaKelas = ($kelompok && is_object($kelompok->kelas)) ? ($kelompok->kelas->nama_kelas ?? null) : null;

            return [
                'kelompok_nama' => $kelompok?->nama_kelompok ?? 'Kelompok',
                'kelas' => $namaKelas,
                'pesan' => $notif->isi,
                'waktu' => $notif->created_at,
            ];
        })->values();

        $sinyalPengingat = $this->bangunSinyalPengingat($daftarKelompokPengingat);

        $totalTerdaftar = $allItems->count();
        $daftarKelas = $this->bangunDaftarKelas($allItems, $kelasIdsPengampu, $periode);

        // Dukungan filter dari query ?kelas= maupun ?class_id= (dari halaman Pilih Kelas)
        $selectedKelas = trim((string) $request->query('kelas', ''));
        if ($selectedKelas === '' && $request->filled('class_id')) {
            $selectedKelas = (string) (Kelas::query()->find($request->integer('class_id'))?->nama_kelas ?? '');
        }

        // 2. Filter Pencarian (nama kelompok, judul proyek/proposal, kelas, atau nama/NIM anggota)
        if ($request->filled('search')) {
            $keyword = mb_strtolower(trim((string) $request->query('search')));
            if ($keyword !== '') {
                $allItems = $allItems->filter(function (Kelompok $item) use ($keyword): bool {
                    $matchNamaKelompok = str_contains(mb_strtolower($item->nama_kelompok ?? ''), $keyword);
                    $judulAsli = (string) ($item->getAttribute('judul_proyek_searchable') ?? '');
                    $matchJudulProyek = $judulAsli !== '' && str_contains(mb_strtolower($judulAsli), $keyword);
                    $namaKelas = is_object($item->kelas) ? ($item->kelas->nama_kelas ?? '') : (string) $item->kelas;
                    $matchKelas = $namaKelas !== '' && str_contains(mb_strtolower($namaKelas), $keyword);
                    $matchAnggota = false;

                    if (isset($item->anggotaKelompok) && is_iterable($item->anggotaKelompok)) {
                        foreach ($item->anggotaKelompok as $ak) {
                            $namaMhs = mb_strtolower($ak->mahasiswa->nama ?? '');
                            $nimMhs = mb_strtolower($ak->mahasiswa->nim ?? '');
                            if (str_contains($namaMhs, $keyword) || str_contains($nimMhs, $keyword)) {
                                $matchAnggota = true;
                                break;
                            }
                        }
                    }

                    return $matchNamaKelompok || $matchJudulProyek || $matchKelas || $matchAnggota;
                });
            }
        }

        // 3. Filter Dropdown Kelas
        if ($selectedKelas !== '') {
            $allItems = $allItems->filter(function (Kelompok $item) use ($selectedKelas): bool {
                $namaKelas = is_object($item->kelas) ? ($item->kelas->nama_kelas ?? null) : $item->kelas;

                return $namaKelas === $selectedKelas;
            });
        }

        // 4. Filter Dropdown Status
        if ($request->filled('status')) {
            $statusFilter = mb_strtolower(trim((string) $request->query('status')));
            $allItems = $allItems->filter(function (Kelompok $item) use ($statusFilter): bool {
                return mb_strtolower($item->status ?? 'berjalan') === $statusFilter;
            });
        }

        // 5. Paginasi manual (default 8 item per halaman)
        $perPage = max(1, (int) $request->query('per_page', 8));
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pagedItems = $allItems->values()->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $kelompokList = new LengthAwarePaginator(
            $pagedItems,
            $allItems->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('dosen.kelompok.index', array_merge(
            $this->sharedViewData(),
            compact(
                'kelompokList',
                'totalTerdaftar',
                'daftarKelas',
                'selectedKelas',
                'daftarKelompokPengingat',
                'sinyalPengingat',
                'riwayatPengingat'
            )
        ));
    }

    public function show($id)
    {
        /** @var Dosen|null $dosen */
        $dosen = Auth::guard('dosen')->user();

        $kelompok = Kelompok::with([
            'kelas',
            'periode',
            'dosen',
            'anggotaKelompok.mahasiswa',
            'logbookMilestone',
            'pengumpulanMilestone.milestone',
            'proposal' => fn ($q) => $q->latest(),
        ])->findOrFail($id);

        $progress = (int) (app(ProgressService::class)->untukKelompok($kelompok)['persen'] ?? 0);
        $this->siapkanAtributKelompok($kelompok, $progress);

        $proposal = $kelompok->proposal->first();
        $logbookList = $kelompok->logbookMilestone;
        $pengumpulanMilestone = PengumpulanMilestone::with('milestone')
            ->where('kelompok_id', $kelompok->id)
            ->latest()
            ->get();

        $pengingatTerakhir = Notifikasi::query()
            ->where('penerima_type', self::TIPE_RIWAYAT_PENGINGAT)
            ->where('penerima_id', $kelompok->id)
            ->when($dosen !== null, fn ($q) => $q->where('tautan', (string) $dosen->id))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        return view('dosen.kelompok.show', array_merge(
            $this->sharedViewData(),
            compact('kelompok', 'proposal', 'logbookList', 'pengumpulanMilestone', 'pengingatTerakhir')
        ));
    }

    /**
     * Mengirim pengingat bimbingan ke mahasiswa anggota kelompok sekaligus mencatat riwayat pengingat dosen.
     */
    public function kirimPengingat(Request $request)
    {
        $validated = $request->validate([
            'kelompok_nama' => 'required|string|max:100',
            'pesan' => 'required|string|max:1000',
        ], [
            'kelompok_nama.required' => 'Kelompok tujuan wajib dipilih.',
            'pesan.required' => 'Pesan pengingat tidak boleh kosong.',
        ]);

        /** @var Dosen|null $dosen */
        $dosen = Auth::guard('dosen')->user();
        $periode = $this->resolvePeriodeDosen();

        $kelompok = Kelompok::with('anggotaKelompok.mahasiswa')
            ->where('nama_kelompok', $validated['kelompok_nama'])
            ->when($periode !== null, fn ($q) => $q->where('periode_id', $periode->id))
            ->when($dosen !== null, function ($q) use ($dosen) {
                $kelasIds = $dosen->dosenPengampu()->pluck('kelas_id')->filter()->unique();
                $q->where(function ($sub) use ($dosen, $kelasIds) {
                    $sub->where('dosen_id', $dosen->id);
                    if ($kelasIds->isNotEmpty()) {
                        $sub->orWhereIn('kelas_id', $kelasIds);
                    }
                });
            })
            ->latest('id')
            ->first()
            ?? Kelompok::with('anggotaKelompok.mahasiswa')
                ->where('nama_kelompok', $validated['kelompok_nama'])
                ->latest('id')
                ->first();

        if ($kelompok !== null) {
            $namaDosen = $dosen?->nama ?? 'Dosen Pengampu';
            $penerimaMahasiswa = $kelompok->anggotaKelompok
                ->map(fn ($ak) => $ak->mahasiswa)
                ->filter()
                ->unique('id');

            foreach ($penerimaMahasiswa as $mhs) {
                Notifikasi::create([
                    'penerima_type' => $mhs->getMorphClass(),
                    'penerima_id' => $mhs->id,
                    'judul' => 'Pengingat Bimbingan: '.$kelompok->nama_kelompok,
                    'isi' => 'Dosen pembimbing ('.$namaDosen.') mengirim pengingat: '.$validated['pesan'],
                    'tautan' => route('mahasiswa.logbook'),
                    'dibaca_pada' => null,
                ]);
            }

            Notifikasi::create([
                'penerima_type' => self::TIPE_RIWAYAT_PENGINGAT,
                'penerima_id' => $kelompok->id,
                'judul' => $namaDosen,
                'isi' => $validated['pesan'],
                'tautan' => $dosen ? (string) $dosen->id : null,
                'dibaca_pada' => now(),
            ]);
        }

        return redirect()
            ->route('dosen.kelompok')
            ->with('success', 'Pengingat bimbingan berhasil dikirim ke '.$validated['kelompok_nama'].'!');
    }

    /**
     * @param  Collection<int, Kelompok>  $kelompokItems
     * @return array{judul: string, pesan: string, kelompok_nama: string}|null
     */
    private function bangunSinyalPengingat(Collection $kelompokItems): ?array
    {
        if ($kelompokItems->isEmpty()) {
            return null;
        }

        $terlambat = $kelompokItems
            ->where('status', 'Terlambat')
            ->sortBy(fn (Kelompok $k) => $k->aktivitas_terakhir?->getTimestamp() ?? 0)
            ->first();

        if ($terlambat !== null) {
            $hari = $terlambat->aktivitas_terakhir ? (int) $terlambat->aktivitas_terakhir->diffInDays(now()) : 7;

            return [
                'judul' => 'Sinyal perhatian',
                'pesan' => $terlambat->nama_kelompok.' belum memperbarui progres selama '.max(1, $hari).' hari terakhir.',
                'kelompok_nama' => $terlambat->nama_kelompok,
            ];
        }

        $menungguReview = $kelompokItems->firstWhere('status', 'Review');
        if ($menungguReview !== null) {
            return [
                'judul' => 'Menunggu tinjauan',
                'pesan' => $menungguReview->nama_kelompok.' memiliki pengajuan atau catatan terbaru yang menunggu tinjauan.',
                'kelompok_nama' => $menungguReview->nama_kelompok,
            ];
        }

        /** @var Kelompok $prioritas */
        $prioritas = $kelompokItems->sortBy('progress')->first();

        return [
            'judul' => 'Pantauan bimbingan',
            'pesan' => $prioritas->nama_kelompok.' saat ini berada pada capaian progres '.($prioritas->progress ?? 0).'%. Kirim pengingat bila diperlukan.',
            'kelompok_nama' => $prioritas->nama_kelompok,
        ];
    }

    private function resolvePeriodeDosen(): ?Periode
    {
        $semesterId = session('dosen.semester_id');

        if (is_numeric($semesterId)) {
            $periodeSession = Periode::query()->find((int) $semesterId);
            if ($periodeSession !== null) {
                return $periodeSession;
            }
        }

        if (is_string($semesterId) && $semesterId !== '') {
            $angka = str_replace('smt', '', $semesterId);
            $periodeNama = Periode::query()->where('nama_periode', 'like', '%'.$angka.'%')->first();
            if ($periodeNama !== null) {
                return $periodeNama;
            }
        }

        return Periode::query()
            ->where('is_aktif', true)
            ->orderByDesc('tanggal_mulai')
            ->orderByDesc('id')
            ->first()
            ?? Periode::query()->latest('id')->first();
    }

    /**
     * Menyelaraskan judul proyek, tanggal aktivitas terakhir, dan status kelompok
     * dengan perhitungan di Dashboard Dosen.
     */
    private function siapkanAtributKelompok(Kelompok $kelompok, int $progress): void
    {
        $proposalTerbaru = $kelompok->proposal
            ->sortByDesc(fn ($proposal) => $proposal->id ?? 0)
            ->first();

        $judulAsli = trim((string) ($kelompok->judul_proyek ?? ''));
        if ($judulAsli === '' && $proposalTerbaru !== null) {
            $judulAsli = trim((string) ($proposalTerbaru->judul ?? ''));
        }

        $tanggalPembaruanTerakhir = collect([
            $kelompok->logbookMilestone->max('updated_at'),
            $kelompok->proposal->max('updated_at'),
            $kelompok->pengumpulanMilestone->max('updated_at'),
        ])->filter()->sortByDesc(fn ($tanggal) => $tanggal->getTimestamp())->first();

        $tanggalAktivitasTerakhir = $tanggalPembaruanTerakhir
            ?? $kelompok->tanggal_dibuat
            ?? $kelompok->created_at
            ?? $kelompok->updated_at;

        $adaMenungguReview = $kelompok->proposal->contains(
            fn ($p) => ! in_array(strtolower((string) ($p->status ?? '')), ['disetujui', 'ditolak', 'revisi'], true)
        ) || $kelompok->logbookMilestone->contains(
            fn ($lb) => in_array(strtolower((string) ($lb->status ?? '')), ['', 'menunggu_review', 'menunggu review', 'menunggu', 'diajukan'], true)
        ) || $kelompok->pengumpulanMilestone->contains(
            fn ($sub) => in_array(strtolower((string) ($sub->status ?? '')), ['', 'diajukan', 'menunggu_review', 'menunggu review'], true)
        );

        $statusAsli = strtolower(trim((string) ($kelompok->status ?? 'aktif')));
        $hariTidakAktif = $tanggalAktivitasTerakhir ? (int) $tanggalAktivitasTerakhir->diffInDays(now()) : 0;

        if ($statusAsli === 'terlambat' || ($hariTidakAktif >= 7 && ! in_array($statusAsli, ['selesai', 'ditangguhkan'], true))) {
            $statusTampil = 'Terlambat';
        } elseif ($statusAsli === 'review' || ($adaMenungguReview && ! in_array($statusAsli, ['selesai', 'ditangguhkan'], true))) {
            $statusTampil = 'Review';
        } elseif ($statusAsli === 'selesai') {
            $statusTampil = 'Selesai';
        } else {
            $statusTampil = 'Berjalan';
        }

        $kelompok->progress = $progress;
        $kelompok->setAttribute('judul_proyek_searchable', $judulAsli);
        $kelompok->judul_proyek = $judulAsli !== '' ? $judulAsli : 'Belum ada judul proyek';
        $kelompok->setAttribute('aktivitas_terakhir', $tanggalAktivitasTerakhir);
        $kelompok->status = $statusTampil;
    }

    /**
     * @param  Collection<int, Kelompok>  $kelompokItems
     * @param  Collection<int, int>  $kelasIdsPengampu
     * @return Collection<int, string>
     */
    private function bangunDaftarKelas(Collection $kelompokItems, Collection $kelasIdsPengampu, ?Periode $periode): Collection
    {
        $kelasDariKelompok = $kelompokItems->map(function (Kelompok $item): ?string {
            return is_object($item->kelas) ? ($item->kelas->nama_kelas ?? null) : (is_string($item->kelas) ? $item->kelas : null);
        })->filter();

        $kelasDariPenugasan = $kelasIdsPengampu->isNotEmpty()
            ? Kelas::query()
                ->whereIn('id', $kelasIdsPengampu)
                ->when($periode !== null, fn ($q) => $q->where('periode_id', $periode->id))
                ->pluck('nama_kelas')
            : collect();

        $gabungan = $kelasDariKelompok->merge($kelasDariPenugasan)->filter()->unique()->sort()->values();

        if ($gabungan->isNotEmpty()) {
            return $gabungan;
        }

        return Kelas::query()
            ->when($periode !== null, fn ($q) => $q->where('periode_id', $periode->id))
            ->orderBy('nama_kelas')
            ->pluck('nama_kelas')
            ->unique()
            ->values();
    }
}
