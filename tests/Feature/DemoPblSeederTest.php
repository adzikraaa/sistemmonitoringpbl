<?php

namespace Tests\Feature;

use App\Models\Kelompok;
use App\Models\Koordinator;
use Database\Seeders\DemoPblSeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\MilestoneSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DemoPblSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_username_demo_masuk_ke_role_yang_sesuai(): void
    {
        $this->seed([MasterDataSeeder::class, MilestoneSeeder::class]);
        $this->app->instance('env', 'local');
        $this->seed(DemoPblSeeder::class);

        $akunDemo = [
            'mhs1' => ['mahasiswa', '9900000001', 'mahasiswa.pilih-semester'],
            'mhs2' => ['mahasiswa', '9900000002', 'mahasiswa.pilih-semester'],
            'mhs3' => ['mahasiswa', '9900000003', 'mahasiswa.pilih-semester'],
            'mhs4' => ['mahasiswa', '9900000004', 'mahasiswa.pilih-semester'],
            'dosen1' => ['dosen', '9900000011', 'dosen.pilih-semester'],
            'dosen2' => ['dosen', '9900000012', 'dosen.pilih-semester'],
            'dosen3' => ['dosen', '9900000013', 'dosen.pilih-semester'],
            'koor1' => ['koordinator', '9900000021', 'koordinator.dashboard'],
        ];

        $nomorAlamat = 0;
        foreach ($akunDemo as $username => [$guard, $identifier, $destination]) {
            $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.'.(++$nomorAlamat)]);
            $this->withSession(['_token' => 'demo-csrf-token'])->post(route('login'), [
                '_token' => 'demo-csrf-token',
                'identifier' => $username,
                'password' => 'password',
            ])->assertRedirect(route($destination));

            $user = Auth::guard($guard)->user();
            $this->assertSame($identifier, $guard === 'mahasiswa' ? $user->nim : $user->nidn);
            Auth::guard($guard)->logout();
        }
    }

    public function test_kelompok_demo_mengikuti_alur_koordinator_untuk_kelas_dengan_tiga_pengampu(): void
    {
        $this->seed([MasterDataSeeder::class, MilestoneSeeder::class]);
        $this->app->instance('env', 'local');
        $this->seed(DemoPblSeeder::class);
        $this->app->instance('env', 'testing');

        $kelompokDemo = Kelompok::where('nama_kelompok', 'Kelompok Demo PBL')->firstOrFail();
        $koordinator = Koordinator::where('nidn', '9900000021')->firstOrFail();

        $this->actingAs($koordinator, 'koordinator')->post(route('koordinator.kelompok.store'), [
            'nama_kelompok' => 'Kelompok Pembanding',
            'kelas_id' => $kelompokDemo->kelas_id,
            'tahun_akademik' => $kelompokDemo->periode->tahun_akademik,
        ])->assertRedirect(route('koordinator.kelompok.index'));

        $pembanding = Kelompok::where('nama_kelompok', 'Kelompok Pembanding')->firstOrFail();
        $this->assertNull($pembanding->dosen_id);
        $this->assertSame($pembanding->dosen_id, $kelompokDemo->dosen_id);
        $this->assertSame($kelompokDemo->nama_kelompok, $kelompokDemo->judul_proyek);
        $this->assertCount(3, $kelompokDemo->kelas->dosenPengampu);
        $this->assertCount(4, $kelompokDemo->mahasiswa);
        $this->assertCount(0, $kelompokDemo->riwayatPenugasan);
        $this->assertCount(0, $kelompokDemo->pengumpulanMilestone);

        $detail = route('koordinator.kelompok.show', $kelompokDemo);
        $this->get($detail)->assertOk()
            ->assertSee('Dosen Pengampu Kelas')
            ->assertSee('3 dosen')
            ->assertDontSee('Dosen Pembimbing')
            ->assertDontSee('Ir. Maya Safitri, M.Sc.');

        $daftar = $this->get(route('koordinator.kelompok.index'))->assertOk()
            ->assertSee('Dosen Pengampu Kelas')
            ->assertDontSee('Dosen Pembimbing');

        foreach ($kelompokDemo->kelas->dosenPengampu as $pengampu) {
            $pasangan = [$pengampu->dosen->nama, $pengampu->mataKuliah->nama_matkul];
            $this->get($detail)->assertSeeInOrder($pasangan);
            $daftar->assertSeeInOrder($pasangan);
        }

        $this->get(route('koordinator.kelompok.index', ['search' => 'Penjaminan Mutu Perangkat Lunak']))
            ->assertOk()->assertSee('Kelompok Demo PBL');

        $kelompokDemo->kelas->dosenPengampu()->delete();
        $this->get($detail)->assertOk()
            ->assertSee('0 dosen')
            ->assertSee('Belum ada dosen pengampu yang ditugaskan ke kelas ini.');
    }

    public function test_seeder_mengoreksi_riwayat_pembimbing_demo_lama_tanpa_menggandakan_anggota(): void
    {
        $this->seed([MasterDataSeeder::class, MilestoneSeeder::class]);
        $this->app->instance('env', 'local');
        $this->seed(DemoPblSeeder::class);

        $kelompok = Kelompok::where('nama_kelompok', 'Kelompok Demo PBL')->firstOrFail();
        $mahasiswa = $kelompok->mahasiswa()->where('nim', '9900000001')->firstOrFail();
        $mahasiswa->update(['password' => 'password-demo-lama']);
        $dosenWebId = $kelompok->kelas->dosenPengampu()
            ->whereHas('dosen', fn ($query) => $query->where('nidn', '9900000011'))->value('dosen_id');
        $kelompok->update(['dosen_id' => $dosenWebId, 'judul_proyek' => null]);
        $kelompok->riwayatPenugasan()->create([
            'dosen_id' => $dosenWebId,
            'periode_id' => $kelompok->periode_id,
            'koordinator_id' => Koordinator::where('nidn', '9900000021')->value('id'),
            'aksi' => 'penugasan_baru',
            'catatan' => 'Penugasan pembimbing awal Kelompok Demo PBL.',
        ]);

        $this->seed(DemoPblSeeder::class);

        $this->assertNull($kelompok->refresh()->dosen_id);
        $this->assertSame($kelompok->nama_kelompok, $kelompok->judul_proyek);
        $this->assertCount(0, $kelompok->riwayatPenugasan);
        $this->assertCount(4, $kelompok->mahasiswa);
        $kelompokTambahan = $kelompok->kelas->kelompok()->whereKeyNot($kelompok->id)->withCount('mahasiswa')->get();
        $this->assertSame(['Kelompok Demo PBL 02', 'Kelompok Demo PBL 03'], $kelompokTambahan->sortBy('nama_kelompok')->pluck('nama_kelompok')->values()->all());
        $this->assertSame([4, 4], $kelompokTambahan->pluck('mahasiswa_count')->all());
        $nimDummy = [];
        foreach ($kelompokTambahan as $item) {
            $this->assertSame(1, $item->anggotaKelompok()->where('is_ketua', true)->count());
            foreach ($item->mahasiswa as $mahasiswaDummy) {
                $this->assertStringStartsWith('DUMMY-PBL-', $mahasiswaDummy->nim);
                $this->assertFalse(Hash::check('password', $mahasiswaDummy->getAuthPassword()));
                $nimDummy[] = $mahasiswaDummy->nim;
            }
        }
        $this->assertCount(8, array_unique($nimDummy));
        $this->assertTrue(Hash::check('password', $mahasiswa->refresh()->getAuthPassword()));
    }
}
