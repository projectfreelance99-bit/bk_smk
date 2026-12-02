<?php

namespace Tests\Feature;

use App\Models\JenisPelanggaran;
use App\Models\Kelas;
use App\Models\Konseling;
use App\Models\Siswa;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class KonselingTotalScoreTest extends TestCase
{
    use DatabaseTransactions;

    public function test_table_displays_accumulated_violation_points_for_each_student(): void
    {
        $guru = User::create([
            'nama' => 'Guru BK Total Skor',
            'username' => 'guru-bk-total-skor',
            'password' => 'password-test',
            'role' => 'guru_bk',
        ]);
        $kelas = Kelas::create([
            'tingkat' => 'XI',
            'nama_kelas' => 'TEST',
            'jurusan' => 'RPL',
        ]);
        $siswa = Siswa::create([
            'nama_siswa' => 'Siswa Total Skor',
            'id_kelas' => $kelas->id_kelas,
            'jenis_kelamin' => 'L',
            'no_ortu' => '081234567890',
        ]);
        $jenisPertama = JenisPelanggaran::create([
            'nama_pelanggaran' => 'Pelanggaran Pengujian',
            'kategori' => 'ringan',
            'poin' => 5,
        ]);
        $jenisKedua = JenisPelanggaran::create([
            'nama_pelanggaran' => 'Pelanggaran Pengujian Kedua',
            'kategori' => 'ringan',
            'poin' => 7,
        ]);

        $konseling = null;

        foreach ([$jenisPertama, $jenisKedua] as $jenis) {
            $konseling = Konseling::create([
                'id_siswa' => $siswa->id_siswa,
                'id_user_bk' => $guru->id,
                'id_guru_bk' => $guru->id,
                'id_kategori' => $jenis->id,
                'tanggal' => '2026-11-24',
                'hasil_konseling' => 'Pengujian total skor.',
                'status_kasus' => 'proses',
            ]);
        }

        $response = $this->actingAs($guru)->getJson(route('guru_bk.konseling.index', [
            'draw' => 1,
            'start' => 0,
            'length' => 100,
        ]));

        $response->assertOk()->assertJsonStructure(['draw', 'recordsTotal', 'recordsFiltered', 'html']);
        $this->assertStringContainsString('12 Poin', $response->json('html'));
        $this->assertStringContainsString('Siswa Total Skor', $response->json('html'));

        $message = app(WhatsAppService::class)->render(
            $konseling,
            "Point Pelanggaran: {poin}\nTotal Skor: {total_skor}"
        );

        $this->assertSame("Point Pelanggaran: 7\nTotal Skor: 12", $message);
    }
}
