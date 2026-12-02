<?php

namespace Tests\Feature;

use App\Models\JenisPelanggaran;
use App\Models\Kelas;
use App\Models\Konseling;
use App\Models\Siswa;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppManualNumberTest extends TestCase
{
    use DatabaseTransactions;

    public function test_add_counseling_form_offers_manual_whatsapp_number(): void
    {
        $guru = User::create([
            'nama' => 'Guru BK Nomor Manual',
            'username' => 'guru-bk-nomor-manual',
            'password' => 'password-test',
            'role' => 'guru_bk',
        ]);

        $this->actingAs($guru)
            ->get(route('guru_bk.konseling.index'))
            ->assertOk()
            ->assertSee('Otomatis dari data siswa')
            ->assertSee('Ketik nomor manual');
    }

    public function test_manual_number_is_used_as_whatsapp_target(): void
    {
        config([
            'services.fonnte.token' => 'token-test',
            'services.fonnte.endpoint' => 'https://fonnte.test/send',
        ]);
        Http::fake([
            'https://fonnte.test/send' => Http::response(['status' => true], 200),
        ]);

        $kelas = new Kelas(['tingkat' => 'XI', 'nama_kelas' => 'RPL 1']);
        $siswa = new Siswa(['nama_siswa' => 'Siswa Penguji', 'no_ortu' => '081111111111']);
        $siswa->setRelation('kelas', $kelas);
        $kategori = new JenisPelanggaran(['nama_pelanggaran' => 'Terlambat', 'poin' => 5]);
        $guru = new User(['nama' => 'Guru BK Penguji']);

        $konseling = new Konseling([
            'tanggal' => '2026-11-24',
            'hasil_konseling' => 'Sudah diberi arahan.',
            'status_kasus' => 'proses',
        ]);
        $konseling->setRelation('siswa', $siswa);
        $konseling->setRelation('kategori', $kategori);
        $konseling->setRelation('guruBk', $guru);

        $result = app(WhatsAppService::class)->send($konseling, null, '082222222222');

        $this->assertTrue($result['success']);
        Http::assertSent(fn ($request) => $request['target'] === '6282222222222');
        $this->assertSame('081111111111', $siswa->no_ortu);
    }
}
