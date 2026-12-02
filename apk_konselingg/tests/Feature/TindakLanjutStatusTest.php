<?php

namespace Tests\Feature;

use App\Models\JenisPelanggaran;
use App\Models\Kelas;
use App\Models\Konseling;
use App\Models\Siswa;
use App\Models\TindakLanjut;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class TindakLanjutStatusTest extends TestCase
{
    use DatabaseTransactions;

    public function test_storing_follow_up_updates_status_kasus(): void
    {
        $data = $this->makeData();

        $this->actingAs($data['guru'])
            ->post(route('guru_bk.tindak_lanjut.store'), [
                'id_konseling' => $data['konseling']->id_konseling,
                'tanggal_monitoring' => '2026-11-25',
                'tindakan' => 'Pemantauan dan pendampingan siswa.',
                'hasil_monitoring' => 'Siswa menunjukkan perkembangan baik.',
                'status' => 'selesai',
            ])
            ->assertRedirect(route('guru_bk.tindak_lanjut.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tindak_lanjut', [
            'id_konseling' => $data['konseling']->id_konseling,
            'id_petugas' => $data['guru']->id,
            'status' => 'selesai',
        ]);
        $this->assertDatabaseHas('konseling_siswa', [
            'id_konseling' => $data['konseling']->id_konseling,
            'status_kasus' => 'selesai',
        ]);
    }

    public function test_guru_cannot_create_follow_up_for_another_gurus_counseling(): void
    {
        $data = $this->makeData();

        $this->actingAs($data['guru'])
            ->post(route('guru_bk.tindak_lanjut.store'), [
                'id_konseling' => $data['konselingLain']->id_konseling,
                'tanggal_monitoring' => '2026-11-25',
                'tindakan' => 'Tidak boleh tersimpan.',
                'status' => 'selesai',
            ])
            ->assertSessionHasErrors('id_konseling');

        $this->assertDatabaseMissing('tindak_lanjut', [
            'id_konseling' => $data['konselingLain']->id_konseling,
            'id_petugas' => $data['guru']->id,
        ]);
    }

    public function test_update_and_delete_keep_counseling_status_in_sync(): void
    {
        $data = $this->makeData();
        $tindakLanjut = TindakLanjut::create([
            'id_konseling' => $data['konseling']->id_konseling,
            'id_petugas' => $data['guru']->id,
            'tanggal_monitoring' => '2026-11-25',
            'tindakan' => 'Tindakan awal.',
            'status' => 'proses',
        ]);

        $this->actingAs($data['guru'])
            ->put(route('guru_bk.tindak_lanjut.update', $tindakLanjut->id_tindak_lanjut), [
                'id_konseling' => $data['konseling']->id_konseling,
                'tanggal_monitoring' => '2026-11-25',
                'tindakan' => 'Tindakan sudah selesai.',
                'hasil_monitoring' => 'Pemantauan selesai.',
                'status' => 'selesai',
            ])
            ->assertRedirect(route('guru_bk.tindak_lanjut.index'));

        $this->assertSame('selesai', $data['konseling']->fresh()->status_kasus);

        $this->actingAs($data['guru'])
            ->delete(route('guru_bk.tindak_lanjut.delete', $tindakLanjut->id_tindak_lanjut))
            ->assertRedirect(route('guru_bk.tindak_lanjut.index'));

        $this->assertDatabaseMissing('tindak_lanjut', [
            'id_tindak_lanjut' => $tindakLanjut->id_tindak_lanjut,
        ]);
        $this->assertSame('proses', $data['konseling']->fresh()->status_kasus);
    }

    public function test_guru_cannot_modify_another_gurus_follow_up(): void
    {
        $data = $this->makeData();
        $tindakLanjut = TindakLanjut::create([
            'id_konseling' => $data['konselingLain']->id_konseling,
            'id_petugas' => $data['guruLain']->id,
            'tanggal_monitoring' => '2026-11-25',
            'tindakan' => 'Data milik guru lain.',
            'status' => 'proses',
        ]);

        $this->actingAs($data['guru'])
            ->put(route('guru_bk.tindak_lanjut.update', $tindakLanjut->id_tindak_lanjut), [
                'id_konseling' => $data['konseling']->id_konseling,
                'tanggal_monitoring' => '2026-11-25',
                'tindakan' => 'Percobaan perubahan.',
                'status' => 'selesai',
            ])
            ->assertNotFound();

        $this->actingAs($data['guru'])
            ->delete(route('guru_bk.tindak_lanjut.delete', $tindakLanjut->id_tindak_lanjut))
            ->assertNotFound();

        $this->assertDatabaseHas('tindak_lanjut', [
            'id_tindak_lanjut' => $tindakLanjut->id_tindak_lanjut,
            'id_petugas' => $data['guruLain']->id,
        ]);
    }

    /** @return array<string, mixed> */
    private function makeData(): array
    {
        $guru = User::create([
            'nama' => 'Guru BK Tindak Lanjut',
            'username' => 'guru-bk-tindak-lanjut',
            'password' => 'password-test',
            'role' => 'guru_bk',
        ]);
        $guruLain = User::create([
            'nama' => 'Guru BK Tindak Lanjut Lain',
            'username' => 'guru-bk-tindak-lanjut-lain',
            'password' => 'password-test',
            'role' => 'guru_bk',
        ]);
        $kelas = Kelas::create([
            'tingkat' => 'XI',
            'nama_kelas' => 'TL-TEST',
            'jurusan' => 'RPL',
        ]);
        $siswa = Siswa::create([
            'nama_siswa' => 'Siswa Tindak Lanjut',
            'id_kelas' => $kelas->id_kelas,
            'jenis_kelamin' => 'L',
            'no_ortu' => '081234567800',
        ]);
        $jenis = JenisPelanggaran::create([
            'nama_pelanggaran' => 'Pelanggaran Tindak Lanjut',
            'kategori' => 'ringan',
            'poin' => 3,
        ]);

        $konseling = $this->createKonseling($siswa, $jenis, $guru);
        $konselingLain = $this->createKonseling($siswa, $jenis, $guruLain);

        return compact('guru', 'guruLain', 'konseling', 'konselingLain');
    }

    private function createKonseling(Siswa $siswa, JenisPelanggaran $jenis, User $guru): Konseling
    {
        return Konseling::create([
            'id_siswa' => $siswa->id_siswa,
            'id_user_bk' => $guru->id,
            'id_guru_bk' => $guru->id,
            'id_kategori' => $jenis->id,
            'tanggal' => '2026-11-25',
            'hasil_konseling' => 'Data pengujian tindak lanjut.',
            'status_kasus' => 'proses',
        ]);
    }
}
