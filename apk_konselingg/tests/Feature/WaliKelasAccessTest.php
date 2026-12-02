<?php

namespace Tests\Feature;

use App\Models\JenisPelanggaran;
use App\Models\Kelas;
use App\Models\Konseling;
use App\Models\Pelanggaran;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class WaliKelasAccessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_wali_kelas_pages_only_display_students_from_assigned_classes(): void
    {
        $data = $this->makeWaliKelasData();

        $this->actingAs($data['wali'])
            ->get(route('wali_kelas.dashboard'))
            ->assertOk()
            ->assertSee($data['siswaSendiri']->nama_siswa)
            ->assertDontSee($data['siswaLain']->nama_siswa);

        $this->actingAs($data['wali'])
            ->get(route('wali_kelas.siswa.index'))
            ->assertOk()
            ->assertSee($data['siswaSendiri']->nama_siswa)
            ->assertDontSee($data['siswaLain']->nama_siswa);

        $this->actingAs($data['wali'])
            ->get(route('wali_kelas.monitoring'))
            ->assertOk()
            ->assertSee($data['siswaSendiri']->nama_siswa)
            ->assertDontSee($data['siswaLain']->nama_siswa);

        $this->actingAs($data['wali'])
            ->get(route('wali_kelas.laporan'))
            ->assertOk()
            ->assertSee($data['siswaSendiri']->nama_siswa)
            ->assertDontSee($data['siswaLain']->nama_siswa);
    }

    public function test_wali_kelas_cannot_open_student_detail_from_another_class(): void
    {
        $data = $this->makeWaliKelasData();

        $this->actingAs($data['wali'])
            ->get(route('wali_kelas.siswa.show', $data['siswaSendiri']->id_siswa))
            ->assertOk()
            ->assertSee($data['siswaSendiri']->nama_siswa);

        $this->actingAs($data['wali'])
            ->get(route('wali_kelas.siswa.show', $data['siswaLain']->id_siswa))
            ->assertNotFound();
    }

    public function test_wali_kelas_report_filter_rejects_another_walis_class(): void
    {
        $data = $this->makeWaliKelasData();

        $this->actingAs($data['wali'])
            ->from(route('wali_kelas.laporan'))
            ->get(route('wali_kelas.laporan', ['id_kelas' => $data['kelasLain']->id_kelas]))
            ->assertRedirect(route('wali_kelas.laporan'))
            ->assertSessionHasErrors('id_kelas');
    }

    public function test_wali_kelas_can_export_scoped_reports(): void
    {
        $data = $this->makeWaliKelasData();

        $this->actingAs($data['wali'])
            ->get(route('wali_kelas.laporan.export.excel'))
            ->assertOk()
            ->assertDownload();

        $pdf = $this->actingAs($data['wali'])
            ->get(route('wali_kelas.laporan.export.pdf'))
            ->assertOk()
            ->assertDownload();

        $this->assertSame('application/pdf', $pdf->headers->get('content-type'));
    }

    public function test_other_roles_cannot_access_wali_kelas_routes(): void
    {
        $data = $this->makeWaliKelasData();

        $this->actingAs($data['guru'])
            ->get(route('wali_kelas.dashboard'))
            ->assertForbidden();
    }

    public function test_only_wali_kelas_users_can_be_assigned_to_a_class(): void
    {
        $data = $this->makeWaliKelasData();
        $admin = User::create([
            'nama' => 'Admin Penguji Wali',
            'username' => 'admin-penguji-wali',
            'password' => 'password-test',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.kelas.store'), [
                'tingkat' => 'XI',
                'nama_kelas' => 'INVALID-WALI',
                'jurusan' => 'RPL',
                'id_wali_kelas' => $data['guru']->id,
            ])
            ->assertSessionHasErrors('id_wali_kelas');
    }

    public function test_assigned_wali_role_cannot_be_changed_before_class_is_reassigned(): void
    {
        $data = $this->makeWaliKelasData();
        $admin = User::create([
            'nama' => 'Admin Ubah Role Wali',
            'username' => 'admin-ubah-role-wali',
            'password' => 'password-test',
            'role' => 'admin',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.user.update', $data['wali']->id), [
                'nama' => $data['wali']->nama,
                'username' => $data['wali']->username,
                'role' => 'guru_bk',
                'no_hp' => $data['wali']->no_hp,
            ])
            ->assertSessionHasErrors('role');

        $this->assertSame('wali_kelas', $data['wali']->fresh()->role);
    }

    /** @return array<string, mixed> */
    private function makeWaliKelasData(): array
    {
        $wali = User::create([
            'nama' => 'Wali Kelas Penguji',
            'username' => 'wali-kelas-penguji',
            'password' => 'password-test',
            'role' => 'wali_kelas',
            'no_hp' => '081111111111',
        ]);
        $waliLain = User::create([
            'nama' => 'Wali Kelas Lain',
            'username' => 'wali-kelas-lain',
            'password' => 'password-test',
            'role' => 'wali_kelas',
        ]);
        $guru = User::create([
            'nama' => 'Guru BK Penguji Wali',
            'username' => 'guru-bk-penguji-wali',
            'password' => 'password-test',
            'role' => 'guru_bk',
        ]);

        $kelasSendiri = Kelas::create([
            'tingkat' => 'XI',
            'nama_kelas' => 'WALI-TEST-A',
            'jurusan' => 'RPL',
            'id_wali_kelas' => $wali->id,
        ]);
        $kelasLain = Kelas::create([
            'tingkat' => 'XI',
            'nama_kelas' => 'WALI-TEST-B',
            'jurusan' => 'TKJ',
            'id_wali_kelas' => $waliLain->id,
        ]);

        $siswaSendiri = Siswa::create([
            'nama_siswa' => 'Siswa Milik Wali Penguji',
            'id_kelas' => $kelasSendiri->id_kelas,
            'jenis_kelamin' => 'L',
            'no_ortu' => '081222222222',
        ]);
        $siswaLain = Siswa::create([
            'nama_siswa' => 'Siswa Kelas Wali Lain',
            'id_kelas' => $kelasLain->id_kelas,
            'jenis_kelamin' => 'P',
            'no_ortu' => '081333333333',
        ]);

        $jenis = JenisPelanggaran::create([
            'nama_pelanggaran' => 'Pelanggaran Pengujian Wali',
            'kategori' => 'ringan',
            'poin' => 5,
        ]);

        foreach ([$siswaSendiri, $siswaLain] as $siswa) {
            Konseling::create([
                'id_siswa' => $siswa->id_siswa,
                'id_user_bk' => $guru->id,
                'id_guru_bk' => $guru->id,
                'id_kategori' => $jenis->id,
                'tanggal' => '2026-11-25',
                'hasil_konseling' => 'Hasil konseling pengujian wali kelas.',
                'status_kasus' => 'proses',
            ]);

            Pelanggaran::create([
                'id_siswa' => $siswa->id_siswa,
                'id_jenis_pelanggaran' => $jenis->id,
                'tanggal' => '2026-11-25',
                'poin' => 5,
                'catatan' => 'Catatan pelanggaran pengujian wali kelas.',
                'status_notifikasi' => 'immediate',
            ]);
        }

        return compact(
            'wali',
            'waliLain',
            'guru',
            'kelasSendiri',
            'kelasLain',
            'siswaSendiri',
            'siswaLain'
        );
    }
}
