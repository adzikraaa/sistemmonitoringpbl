<?php

namespace App\Http\Controllers\Koordinator;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\DosenPengampu;
use App\Models\Kelas;
use App\Models\MataKuliah;
use App\Models\Periode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenugasanDosenController extends Controller
{
    public const MAX_KAPASITAS_DOSEN = 1;
    public const TOTAL_MK_WAJIB = 3;

    /**
     * Menentukan semester berdasarkan tingkat kelas dan periode.
     * Contoh: SIB 3A + Ganjil = semester 5.
     */
    private function getSemesterKelas(Kelas $kelas): ?int
    {
        $namaPeriode = $kelas->periode?->namaSemester();

        if (! $namaPeriode) {
            return null;
        }

        if (! preg_match('/\bSIB\s*([1-4])[A-Z]?\b/i', $kelas->nama_kelas, $matches)) {
            return null;
        }

        $tingkat = (int) $matches[1];

        if (strcasecmp($namaPeriode, 'Ganjil') === 0) {
            return ($tingkat * 2) - 1;
        }

        if (strcasecmp($namaPeriode, 'Genap') === 0) {
            return $tingkat * 2;
        }

        return null;
    }

    /**
     * Mengambil periode akademik aktif.
     */
    private function getPeriodeAktif(): Periode
    {
        $periode = Periode::where('is_aktif', true)->first();

        if (! $periode) {
            abort(500, 'Tidak ada periode akademik aktif di sistem.');
        }

        return $periode;
    }

    /**
     * Mengambil kelas aktif yang berada pada periode aktif.
     */
    private function getKelasPeriodeAktif(Periode $periode)
    {
        return Kelas::with('periode')
            ->where('is_aktif', true)
            ->where('periode_id', $periode->id)
            ->orderBy('nama_kelas')
            ->get();
    }

    /**
     * Menampilkan halaman Penugasan Dosen.
     */
    public function index(Request $request)
    {
        $activePeriode = $this->getPeriodeAktif();

        $kelasList = $this->getKelasPeriodeAktif($activePeriode);

        foreach ($kelasList as $kelas) {
            $kelas->semester_akademik = $this->getSemesterKelas($kelas);
        }

        $selectedKelasId = $request->query('kelas_id');

        if (! $kelasList->contains('id', (int) $selectedKelasId)) {
            $selectedKelasId = null;
        }

        if ($request->filled('search')) {
            $searchTerm = strtolower(trim($request->query('search')));

            $matchedKelas = $kelasList->first(function ($kelas) use ($searchTerm) {
                return str_contains(
                    strtolower($kelas->nama_kelas),
                    $searchTerm
                );
            });

            if ($matchedKelas) {
                $selectedKelasId = $matchedKelas->id;
            }
        }

        $selectedKelas = $selectedKelasId
            ? $kelasList->firstWhere('id', (int) $selectedKelasId)
            : $kelasList->first();

        $selectedSemester = $selectedKelas
            ? $selectedKelas->semester_akademik
            : null;

        // Semua mata kuliah aktif disediakan untuk filter dinamis pada drawer.
        $mataKuliahDrawerList = MataKuliah::where('is_aktif', true)
            ->orderBy('id')
            ->get();

        // Tabel hanya menampilkan mata kuliah sesuai prodi dan semester kelas.
        $mataKuliahList = collect();

        if ($selectedKelas && $selectedSemester !== null) {
            $mataKuliahList = MataKuliah::where('is_aktif', true)
                ->where('prodi', $selectedKelas->prodi)
                ->where('semester', $selectedSemester)
                ->orderBy('id')
                ->get();
        }

        // Penugasan dibatasi pada kelas di periode aktif.
        $allPengampu = DosenPengampu::with([
            'dosen',
            'mataKuliah',
            'kelas.periode',
        ])
            ->whereIn('kelas_id', $kelasList->pluck('id'))
            ->get();

        // Ringkasan kelengkapan penugasan per kelas.
        $kelasChips = [];
        $kelasTerliputCount = 0;
        $totalWajibPerKelas = self::TOTAL_MK_WAJIB;

        foreach ($kelasList as $kelas) {
            $countAssigned = $allPengampu
                ->where('kelas_id', $kelas->id)
                ->count();

            $isLengkap = $countAssigned >= $totalWajibPerKelas;

            if ($isLengkap) {
                $kelasTerliputCount++;
            }

            $kelasChips[] = [
                'id' => $kelas->id,
                'nama' => $kelas->nama_kelas,
                'assigned' => $countAssigned,
                'total' => $totalWajibPerKelas,
                'is_lengkap' => $isLengkap,
                'is_active' => $selectedKelas
                    && $selectedKelas->id === $kelas->id,
            ];
        }

        // Menyiapkan baris tabel untuk kelas terpilih.
        $tableRows = [];

        $selectedKelasPengampu = $selectedKelas
            ? $allPengampu->where('kelas_id', $selectedKelas->id)
            : collect();

        foreach ($mataKuliahList as $mk) {
            $pengampu = $selectedKelasPengampu
                ->firstWhere('mata_kuliah_id', $mk->id);

            $kelasTerliputGlobal = $allPengampu
                ->where('mata_kuliah_id', $mk->id)
                ->unique('kelas_id')
                ->count();

            $tableRows[] = [
                'mata_kuliah_id' => $mk->id,
                'nama_matkul' => $mk->nama_matkul,
                'sks' => $mk->sks ?? 3,
                'semester_label' => 'Semester '.$selectedSemester,
                'kelas_terliput' => $kelasTerliputGlobal,
                'pengampu_id' => $pengampu?->id,
                'dosen' => $pengampu?->dosen,
                'is_assigned' => $pengampu !== null
                    && $pengampu->dosen !== null,
                'kelas_nama' => $selectedKelas?->nama_kelas ?? '-',
                'kelas_id' => $selectedKelas?->id,
            ];
        }

        // Statistik dosen dan mata kuliah.
        $dosenTersediaCount = Dosen::where('is_aktif', true)->count();

        $mkTerliputDiKelas = collect($tableRows)
            ->where('is_assigned', true)
            ->count();

        $sisaMataKuliah = max(
            0,
            $totalWajibPerKelas - $mkTerliputDiKelas
        );

        $metrik = [
            'dosen_tersedia' => $dosenTersediaCount,
            'kelas_terliput_ratio' => "{$kelasTerliputCount} / ".max(1, $kelasList->count()),
            'mk_terliput_ratio' => "{$mkTerliputDiKelas} / {$totalWajibPerKelas}",
            'sisa_mk' => $sisaMataKuliah,
        ];

        // Direktori dosen aktif beserta jumlah penugasannya.
        $dosenListRaw = Dosen::where('is_aktif', true)
            ->orderBy('nidn')
            ->get();

        $direktoriDosen = [];

        foreach ($dosenListRaw as $dosen) {
            $dosenAssignments = $allPengampu
                ->where('dosen_id', $dosen->id);

            $assignedCount = $dosenAssignments->count();

            $slotTersedia = max(
                0,
                self::MAX_KAPASITAS_DOSEN - $assignedCount
            );

            $assignmentTexts = [];

            foreach ($dosenAssignments as $asgn) {
                $assignmentTexts[] = (
                    $asgn->mataKuliah?->nama_matkul ?? ''
                ).' ('.(
                    $asgn->kelas?->nama_kelas ?? ''
                ).')';
            }

            $subtitleDetail = ! empty($assignmentTexts)
                ? ($dosen->nidn.' · '.implode(', ', $assignmentTexts))
                : ($dosen->nidn.' · Belum ada penugasan');

            $direktoriDosen[] = [
                'id' => $dosen->id,
                'nama' => $dosen->nama,
                'nidn' => $dosen->nidn,
                'initials' => $this->extractInitials($dosen->nama),
                'subtitle' => $subtitleDetail,
                'assigned_count' => $assignedCount,
                'max_capacity' => self::MAX_KAPASITAS_DOSEN,
                'slot_tersedia' => $slotTersedia,
                'percent' => min(
                    100,
                    round(
                        ($assignedCount / self::MAX_KAPASITAS_DOSEN) * 100
                    )
                ),
                'is_penuh' => $assignedCount >= self::MAX_KAPASITAS_DOSEN,
            ];
        }

        return view('koordinator.penugasan-dosen', compact(
            'activePeriode',
            'kelasList',
            'selectedKelas',
            'selectedSemester',
            'mataKuliahList',
            'mataKuliahDrawerList',
            'tableRows',
            'metrik',
            'kelasChips',
            'direktoriDosen'
        ));
    }

    /**
     * Menyimpan satu penugasan dosen untuk satu mata kuliah.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'dosen_id' => 'required|exists:dosen,id',
            'kelas_id' => 'required|exists:kelas,id',
            'mata_kuliah_ids' => 'required|array|size:1',
            'mata_kuliah_ids.*' => 'required|exists:mata_kuliah,id',
        ], [
            'dosen_id.required' => 'Pilih dosen penilai terlebih dahulu.',
            'dosen_id.exists' => 'Dosen penilai yang dipilih tidak valid.',
            'kelas_id.required' => 'Pilih kelas terlebih dahulu.',
            'kelas_id.exists' => 'Kelas yang dipilih tidak valid.',
            'mata_kuliah_ids.required' => 'Pilih satu mata kuliah wajib penilai.',
            'mata_kuliah_ids.size' => 'Satu dosen hanya boleh memilih satu mata kuliah.',
        ]);

        $activePeriode = $this->getPeriodeAktif();

        $dosen = Dosen::where('is_aktif', true)
            ->findOrFail($validated['dosen_id']);

        $kelas = Kelas::with('periode')
            ->where('is_aktif', true)
            ->where('periode_id', $activePeriode->id)
            ->findOrFail($validated['kelas_id']);

        $semesterKelas = $this->getSemesterKelas($kelas);

        if ($semesterKelas === null) {
            throw ValidationException::withMessages([
                'kelas_id' => 'Semester kelas tidak dapat ditentukan. Periksa nama kelas dan periode akademik.',
            ]);
        }

        $mataKuliah = MataKuliah::where('is_aktif', true)
            ->where('prodi', $kelas->prodi)
            ->where('semester', $semesterKelas)
            ->find($validated['mata_kuliah_ids'][0]);

        if (! $mataKuliah) {
            throw ValidationException::withMessages([
                'mata_kuliah_ids' => 'Mata kuliah tidak sesuai dengan program studi dan semester kelas yang dipilih.',
            ]);
        }

        // Hitung penugasan dosen pada periode aktif.
        // Penugasan untuk kelas dan mata kuliah yang sama dikecualikan,
        // karena data tersebut akan diperbarui oleh updateOrCreate.
        $currentAssignments = DosenPengampu::where('dosen_id', $dosen->id)
            ->whereHas('kelas', function ($query) use ($activePeriode) {
                $query->where('periode_id', $activePeriode->id);
            })
            ->where(function ($query) use ($kelas, $validated) {
                $query->where('kelas_id', '!=', $kelas->id)
                    ->orWhereNotIn(
                        'mata_kuliah_id',
                        $validated['mata_kuliah_ids']
                    );
            })
            ->count();

        $newTotal = $currentAssignments
            + count($validated['mata_kuliah_ids']);

        if ($newTotal > self::MAX_KAPASITAS_DOSEN) {
            throw ValidationException::withMessages([
                'dosen_id' => "Dosen {$dosen->nama} sudah memiliki penugasan pada periode ini. Satu dosen hanya boleh memilih satu mata kuliah.",
            ]);
        }

        DB::transaction(function () use ($validated, $dosen, $kelas) {
            foreach ($validated['mata_kuliah_ids'] as $mkId) {
                DosenPengampu::updateOrCreate(
                    [
                        'kelas_id' => $kelas->id,
                        'mata_kuliah_id' => $mkId,
                    ],
                    [
                        'dosen_id' => $dosen->id,
                    ]
                );
            }
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Penugasan dosen penilai ({$dosen->nama}) berhasil disimpan untuk {$kelas->nama_kelas}.",
            ]);
        }

        return redirect()
            ->route('koordinator.penugasan-dosen.index', [
                'kelas_id' => $kelas->id,
            ])
            ->with(
                'success',
                "Penugasan dosen penilai ({$dosen->nama}) berhasil disimpan untuk kelas {$kelas->nama_kelas}."
            );
    }

    /**
     * Mengubah dosen penilai pada penugasan yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $activePeriode = $this->getPeriodeAktif();

        $pengampu = DosenPengampu::with('kelas.periode')
            ->findOrFail($id);

        if (
            ! $pengampu->kelas
            || ! $pengampu->kelas->is_aktif
            || (int) $pengampu->kelas->periode_id !== (int) $activePeriode->id
        ) {
            abort(404, 'Penugasan tidak ditemukan pada periode aktif.');
        }

        $validated = $request->validate([
            'dosen_id' => 'required|exists:dosen,id',
        ], [
            'dosen_id.required' => 'Pilih dosen penilai pengganti.',
            'dosen_id.exists' => 'Dosen yang dipilih tidak valid.',
        ]);

        $dosenBaru = Dosen::where('is_aktif', true)
            ->findOrFail($validated['dosen_id']);

        if ((int) $pengampu->dosen_id !== (int) $dosenBaru->id) {
            $assignedCount = DosenPengampu::where('dosen_id', $dosenBaru->id)
                ->whereHas('kelas', function ($query) use ($activePeriode) {
                    $query->where('periode_id', $activePeriode->id);
                })
                ->count();

            if ($assignedCount >= self::MAX_KAPASITAS_DOSEN) {
                throw ValidationException::withMessages([
                    'dosen_id' => "Dosen {$dosenBaru->nama} sudah memiliki penugasan pada periode ini. Satu dosen hanya boleh memilih satu mata kuliah.",
                ]);
            }
        }

        $pengampu->update([
            'dosen_id' => $dosenBaru->id,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => "Dosen penilai berhasil diperbarui menjadi {$dosenBaru->nama}.",
            ]);
        }

        return redirect()
            ->route('koordinator.penugasan-dosen.index', [
                'kelas_id' => $pengampu->kelas_id,
            ])
            ->with(
                'success',
                "Dosen penilai berhasil diperbarui menjadi {$dosenBaru->nama}."
            );
    }

    /**
     * Menghapus penugasan dosen.
     */
    public function destroy($id)
    {
        $pengampu = DosenPengampu::findOrFail($id);

        $kelasId = $pengampu->kelas_id;

        $matkulNama = $pengampu->mataKuliah?->nama_matkul
            ?? 'Mata Kuliah';

        $pengampu->delete();

        return redirect()
            ->route('koordinator.penugasan-dosen.index', [
                'kelas_id' => $kelasId,
            ])
            ->with(
                'success',
                "Penugasan dosen penilai untuk {$matkulNama} berhasil dibatalkan."
            );
    }

    /**
     * Endpoint API JSON.
     */
    public function apiData(Request $request): JsonResponse
    {
        $activePeriode = $this->getPeriodeAktif();

        $dosenList = Dosen::where('is_aktif', true)
            ->orderBy('nidn')
            ->get()
            ->map(function ($dosen) use ($activePeriode) {
                $count = DosenPengampu::where('dosen_id', $dosen->id)
                    ->whereHas('kelas', function ($query) use ($activePeriode) {
                        $query->where('periode_id', $activePeriode->id);
                    })
                    ->count();

                return [
                    'id' => $dosen->id,
                    'nama' => $dosen->nama,
                    'nidn' => $dosen->nidn,
                    'assigned_count' => $count,
                    'slot_tersedia' => max(
                        0,
                        self::MAX_KAPASITAS_DOSEN - $count
                    ),
                    'is_penuh' => $count >= self::MAX_KAPASITAS_DOSEN,
                ];
            });

        $kelasList = $this->getKelasPeriodeAktif($activePeriode)
            ->map(function ($kelas) {
                return [
                    'id' => $kelas->id,
                    'nama_kelas' => $kelas->nama_kelas,
                    'prodi' => $kelas->prodi,
                    'semester' => $this->getSemesterKelas($kelas),
                ];
            });

        $mataKuliahQuery = MataKuliah::where('is_aktif', true);

        if ($request->filled('kelas_id')) {
            $kelas = Kelas::with('periode')
                ->where('is_aktif', true)
                ->where('periode_id', $activePeriode->id)
                ->find($request->query('kelas_id'));

            if ($kelas) {
                $semester = $this->getSemesterKelas($kelas);

                if ($semester !== null) {
                    $mataKuliahQuery
                        ->where('prodi', $kelas->prodi)
                        ->where('semester', $semester);
                } else {
                    $mataKuliahQuery->whereRaw('1 = 0');
                }
            } else {
                $mataKuliahQuery->whereRaw('1 = 0');
            }
        }

        $mataKuliahList = $mataKuliahQuery
            ->orderBy('id')
            ->get(['id', 'nama_matkul', 'prodi', 'semester', 'sks']);

        return response()->json([
            'dosen' => $dosenList,
            'kelas' => $kelasList,
            'mata_kuliah' => $mataKuliahList,
        ]);
    }

    /**
     * Membuat inisial nama dosen.
     */
    private function extractInitials(string $name): string
    {
        $clean = preg_replace(
            '/\b(Dr\.|Prof\.|Ir\.|M\.Kom\.|M\.T\.|M\.Sc\.|S\.Kom\.|S\.T\.)\b/i',
            '',
            $name
        );

        $clean = trim(preg_replace('/[,\.]/', ' ', $clean));

        $words = array_values(array_filter(explode(' ', $clean)));

        if (empty($words)) {
            return strtoupper(substr($name, 0, 2));
        }

        if (count($words) === 1) {
            return strtoupper(substr($words[0], 0, 2));
        }

        return strtoupper(
            substr($words[0], 0, 1)
            .substr($words[count($words) - 1], 0, 1)
        );
    }
}