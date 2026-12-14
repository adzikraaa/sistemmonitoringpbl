<?php

namespace App\Http\Controllers\Koordinator;

use App\Http\Controllers\Controller;
use App\Models\AnggotaKelompok;
use App\Models\Kelas;
use App\Models\Kelompok;
use App\Models\Mahasiswa;
use App\Models\Periode;
use App\Models\RiwayatPenugasanDosen;
use App\Services\ProgressService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KelompokController extends Controller
{
    public function index(Request $request, ProgressService $progressService): View
    {
        $query = $this->kelompokAktifUntukKoordinator($request)->with([
            'kelas.periode',
            'kelas.dosenPengampu.dosen',
            'kelas.dosenPengampu.mataKuliah',
            'anggotaKelompok.mahasiswa',
            'periode',
        ]);

        if ($request->filled('kelas_id')) {
            $query->where('kelas_id', $request->kelas_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kelompok', 'like', "%{$search}%")
                    ->orWhere('judul_proyek', 'like', "%{$search}%")
                    ->orWhereHas('anggotaKelompok.mahasiswa', function ($m) use ($search) {
                        $m->where('nama', 'like', "%{$search}%")
                            ->orWhere('nim', 'like', "%{$search}%");
                    })
                    ->orWhereRelation('kelas.dosenPengampu.dosen', 'nama', 'like', "%{$search}%")
                    ->orWhereRelation('kelas.dosenPengampu.mataKuliah', 'nama_matkul', 'like', "%{$search}%");
            });
        }

        $kelompokList = $query->orderByDesc('tanggal_dibuat')
            ->orderBy('nama_kelompok')
            ->paginate(10)
            ->withQueryString();

        $progressByKelompok = $progressService->untukDaftar($kelompokList->items());

        $kelasList = Kelas::with('periode')->whereRelation('periode', 'is_aktif', true)
            ->when($request->user('koordinator')->adalahAkunDemo(), fn (Builder $query) => $query->where('nama_kelas', Kelas::NAMA_DEMO_PBL))
            ->orderBy('nama_kelas')->get();
        $tahunAkademikList = Periode::where('is_aktif', true)->distinct()->pluck('tahun_akademik');
        $kelompokMahasiswaOptions = Mahasiswa::where('is_aktif', true)->with('kelas')
            ->when($request->user('koordinator')->adalahAkunDemo(), fn (Builder $query) => $query->whereIn('kelas_id', $kelasList->pluck('id')))
            ->orderBy('nama')->get()
            ->map(fn (Mahasiswa $mahasiswa): array => [
                'id' => $mahasiswa->id,
                'nama' => $mahasiswa->nama,
                'nim' => $mahasiswa->nim,
                'kelas' => $mahasiswa->kelas?->nama_kelas ?? 'Tanpa Kelas',
                'label' => $mahasiswa->nama.' — '.$mahasiswa->nim.' ('.($mahasiswa->kelas?->nama_kelas ?? 'Tanpa Kelas').')',
            ]);

        return view('koordinator.kelompok', compact(
            'kelompokList',
            'progressByKelompok',
            'kelasList',
            'tahunAkademikList',
            'kelompokMahasiswaOptions'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelompok' => 'required|string|max:120',
            'judul_proyek' => 'nullable|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_akademik' => 'required|string|exists:periode,tahun_akademik',
            'mahasiswa_ids' => 'nullable|array',
            'mahasiswa_ids.*' => 'exists:mahasiswa,id',
        ]);

        $kelas = $this->kelasUntukTahunAkademik($request);
        $this->pastikanAnggotaDemoDariKelas($request, $kelas, $request->input('mahasiswa_ids') ?? []);
        $dosenId = $this->dosenPengampuKelompok($kelas);

        DB::transaction(function () use ($request, $kelas, $dosenId) {
            $kelompok = Kelompok::create([
                'nama_kelompok' => $request->nama_kelompok,
                'judul_proyek' => $request->judul_proyek ?: $request->nama_kelompok,
                'dosen_id' => $dosenId,
                'kelas_id' => $request->kelas_id,
                'periode_id' => $kelas->periode_id,
                'status' => 'Aktif',
                'tanggal_dibuat' => now()->toDateString(),
            ]);

            // Catat penugasan dosen awal jika dosen tersedia.
            if ($dosenId !== null) {
                RiwayatPenugasanDosen::create([
                    'kelompok_id' => $kelompok->id,
                    'dosen_id' => $dosenId,
                    'dosen_sebelumnya_id' => null,
                    'periode_id' => $kelas->periode_id,
                    'koordinator_id' => Auth::guard('koordinator')->id(),
                    'aksi' => 'penugasan_baru',
                    'catatan' => 'Penugasan dosen awal saat kelompok dibuat.',
                ]);
            }

            $mahasiswaIds = collect($request->input('mahasiswa_ids', []))
                ->filter()
                ->unique()
                ->values()
                ->all();

            foreach ($mahasiswaIds as $index => $mahasiswaId) {
                $kelompok->anggotaKelompok()->create([
                    'mahasiswa_id' => $mahasiswaId,
                    'role_label' => $index === 0 ? 'Ketua' : 'Anggota',
                    'is_ketua' => $index === 0,
                ]);
            }
        });

        return redirect()
            ->route('koordinator.kelompok.index')
            ->with('success', 'Kelompok berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_kelompok' => 'required|string|max:120',
            'judul_proyek' => 'nullable|string|max:255',
            'kelas_id' => 'required|exists:kelas,id',
            'tahun_akademik' => 'required|string|exists:periode,tahun_akademik',
            'mahasiswa_ids' => 'nullable|array',
            'mahasiswa_ids.*' => 'exists:mahasiswa,id',
        ]);

        $kelas = $this->kelasUntukTahunAkademik($request);
        $this->pastikanAnggotaDemoDariKelas($request, $kelas, $request->input('mahasiswa_ids') ?? []);

        DB::transaction(function () use ($request, $id, $kelas) {
            // Mengunci baris kelompok selama proses perubahan.
            $kelompok = $this->kelompokAktifUntukKoordinator($request)->lockForUpdate()->findOrFail($id);

            $dosenSebelumnyaId = $kelompok->dosen_id !== null
                ? (int) $kelompok->dosen_id
                : null;

            $dosenBaruId = $this->dosenPengampuKelompok($kelas, $dosenSebelumnyaId);

            $kelompok->update([
                'nama_kelompok' => $request->nama_kelompok,
                'judul_proyek' => $request->judul_proyek ?: $request->nama_kelompok,
                'dosen_id' => $dosenBaruId,
                'kelas_id' => $request->kelas_id,
                'periode_id' => $kelas->periode_id,
            ]);

            // Catat hanya jika dosen pembimbing benar-benar berubah.
            if ($dosenSebelumnyaId !== $dosenBaruId) {
                RiwayatPenugasanDosen::create([
                    'kelompok_id' => $kelompok->id,
                    'dosen_id' => $dosenBaruId,
                    'dosen_sebelumnya_id' => $dosenSebelumnyaId,
                    'periode_id' => $kelas->periode_id,
                    'koordinator_id' => Auth::guard('koordinator')->id(),
                    'aksi' => match (true) {
                        $dosenBaruId === null => 'pembatalan',
                        $dosenSebelumnyaId === null => 'penugasan_baru',
                        default => 'perubahan_dosen',
                    },
                    'catatan' => $dosenSebelumnyaId === null
                        ? 'Penugasan dosen pembimbing pada kelompok.'
                        : 'Perubahan dosen pembimbing kelompok.',
                ]);
            }

            $selectedMahasiswaIds = collect(
                $request->input('mahasiswa_ids', [])
            )
                ->filter()
                ->unique()
                ->values()
                ->all();

            $existingMahasiswaIds = $kelompok->anggotaKelompok()
                ->pluck('mahasiswa_id')
                ->all();

            $newMahasiswaIds = array_diff(
                $selectedMahasiswaIds,
                $existingMahasiswaIds
            );

            foreach ($newMahasiswaIds as $index => $mahasiswaId) {
                $kelompok->anggotaKelompok()->create([
                    'mahasiswa_id' => $mahasiswaId,
                    'role_label' => $index === 0 ? 'Ketua' : 'Anggota',
                    'is_ketua' => $index === 0,
                ]);
            }
        });

        return redirect()
            ->route('koordinator.kelompok.index')
            ->with('success', 'Kelompok berhasil diperbarui.');
    }

    private function kelasUntukTahunAkademik(Request $request): Kelas
    {
        $kelas = Kelas::with('periode')->findOrFail($request->input('kelas_id'));

        if ($request->user('koordinator')->adalahAkunDemo() && $kelas->nama_kelas !== Kelas::NAMA_DEMO_PBL) {
            throw ValidationException::withMessages([
                'kelas_id' => 'Pilih kelas SIB Demo PBL.',
            ]);
        }

        if (! $kelas->periode?->is_aktif) {
            throw ValidationException::withMessages([
                'kelas_id' => 'Pilih kelas dari periode aktif.',
            ]);
        }

        if ($kelas->periode?->tahun_akademik !== $request->input('tahun_akademik')) {
            throw ValidationException::withMessages([
                'kelas_id' => 'Pilih kelas yang terdaftar pada tahun akademik tersebut.',
            ]);
        }

        return $kelas;
    }

    private function kelompokAktifUntukKoordinator(Request $request): Builder
    {
        return Kelompok::periodeAktif()->when(
            $request->user('koordinator')->adalahAkunDemo(),
            fn (Builder $query) => $query->whereRelation('kelas', 'nama_kelas', Kelas::NAMA_DEMO_PBL)
        );
    }

    private function pastikanAnggotaDemoDariKelas(Request $request, Kelas $kelas, array $mahasiswaIds): void
    {
        if ($request->user('koordinator')->adalahAkunDemo() && $mahasiswaIds !== []
            && Mahasiswa::where('kelas_id', $kelas->id)->whereIn('id', $mahasiswaIds)->count() !== count(array_unique($mahasiswaIds))) {
            throw ValidationException::withMessages([
                'mahasiswa_id' => 'Pilih mahasiswa dari kelas SIB Demo PBL.',
            ]);
        }
    }

    private function dosenPengampuKelompok(Kelas $kelas, ?int $dosenSaatIni = null): ?int
    {
        $dosenIds = $kelas->dosenPengampu()
            ->whereHas('dosen', fn ($query) => $query->where('is_aktif', true))
            ->distinct()
            ->pluck('dosen_id');

        if ($dosenIds->count() === 1) {
            return (int) $dosenIds->first();
        }

        return $dosenIds->contains($dosenSaatIni) ? $dosenSaatIni : null;
    }

    public function show(Request $request, $id)
    {
        $kelompok = $this->kelompokAktifUntukKoordinator($request)->with([
            'kelas.dosenPengampu.dosen',
            'kelas.dosenPengampu.mataKuliah',
            'periode',
            'anggotaKelompok.mahasiswa',
        ])->findOrFail($id);

        $mahasiswaList = Mahasiswa::query()
            ->where('kelas_id', $kelompok->kelas_id)
            ->where('is_aktif', true)
            ->whereNotIn(
                'id',
                AnggotaKelompok::query()
                    ->whereHas('kelompok', function ($query) use ($kelompok) {
                        $query->where('periode_id', $kelompok->periode_id);
                    })
                    ->select('mahasiswa_id')
            )
            ->orderBy('nama')
            ->get();

        return view('koordinator.kelompok-detail', compact(
            'kelompok',
            'mahasiswaList'
        ));
    }

    public function storeAnggota(Request $request, $id)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswa,id',
            'role_label' => 'nullable|string|max:50',
        ]);

        $kelompok = $this->kelompokAktifUntukKoordinator($request)->with('anggotaKelompok')->findOrFail($id);
        if ($request->user('koordinator')->adalahAkunDemo()) {
            $this->pastikanAnggotaDemoDariKelas($request, $kelompok->kelas, [$request->mahasiswa_id]);
        }

        $mahasiswaSudahTerdaftar = AnggotaKelompok::query()
            ->where('mahasiswa_id', $request->mahasiswa_id)
            ->whereHas('kelompok', function ($query) use ($kelompok) {
                $query->where('periode_id', $kelompok->periode_id);
            })
            ->exists();

        if ($mahasiswaSudahTerdaftar) {
            return back()->withErrors([
                'mahasiswa_id' => 'Mahasiswa sudah tergabung dalam kelompok lain pada periode ini.',
            ]);
        }

        if ($kelompok->anggotaKelompok()->count() >= 4) {
            return back()->withErrors([
                'mahasiswa_id' => 'Kapasitas kelompok sudah penuh.',
            ]);
        }

        $roleLabel = $request->role_label ?: 'Anggota';

        $kelompok->anggotaKelompok()->create([
            'mahasiswa_id' => $request->mahasiswa_id,
            'role_label' => $roleLabel,
            'is_ketua' => strtolower($roleLabel) === 'ketua',
        ]);

        return redirect()
            ->route('koordinator.kelompok.show', $kelompok->id)
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:Aktif,Nonaktif',
        ]);

        $kelompok = $this->kelompokAktifUntukKoordinator($request)->findOrFail($id);

        $kelompok->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('koordinator.kelompok.index')
            ->with('success', $request->status === 'Nonaktif'
                ? 'Kelompok '.$kelompok->nama_kelompok.' dinonaktifkan. Anggota tidak dapat mengakses ruang mahasiswa.'
                : 'Status kelompok berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        $kelompok = $this->kelompokAktifUntukKoordinator($request)->with([
            'anggotaKelompok',
            'proposal',
        ])->findOrFail($id);

        $kelompok->anggotaKelompok()->delete();
        $kelompok->proposal()->delete();

        $namaKelompok = $kelompok->nama_kelompok;
        $kelompok->delete();

        return redirect()
            ->route('koordinator.kelompok.index')
            ->with('success', "Kelompok {$namaKelompok} berhasil dihapus.");
    }
}
