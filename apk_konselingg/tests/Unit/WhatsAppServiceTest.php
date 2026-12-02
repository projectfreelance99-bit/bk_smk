<?php

namespace Tests\Unit;

use App\Models\JenisPelanggaran;
use App\Models\Kelas;
use App\Models\Konseling;
use App\Models\Siswa;
use App\Models\User;
use App\Services\WhatsAppService;
use PHPUnit\Framework\TestCase;

class WhatsAppServiceTest extends TestCase
{
    public function test_it_replaces_all_supported_template_variables(): void
    {
        $kelas = new Kelas([
            'tingkat' => 'XI',
            'nama_kelas' => 'RPL 1',
            'jurusan' => 'Rekayasa Perangkat Lunak',
        ]);

        $siswa = new Siswa([
            'nama_siswa' => 'Ahmad Fauzan',
            'no_ortu' => '081234567890',
        ]);
        $siswa->setAttribute('total_skor', 25);
        $siswa->setRelation('kelas', $kelas);

        $kategori = new JenisPelanggaran([
            'nama_pelanggaran' => 'Terlambat',
            'poin' => 10,
        ]);

        $guru = new User(['nama' => 'Ibu Nurhayati']);

        $konseling = new Konseling([
            'tanggal' => '2026-11-19',
            'hasil_konseling' => 'Siswa memahami arahan.',
            'status_kasus' => 'proses',
        ]);
        $konseling->setRelation('siswa', $siswa);
        $konseling->setRelation('kategori', $kategori);
        $konseling->setRelation('guruBk', $guru);

        $template = '{nama_siswa}|{kelas}|{tanggal}|{jenis_pelanggaran}|{poin}|{total_skor}|{hasil_konseling}|{status}|{nama_guru_bk}|{nama_sekolah}';

        $message = (new WhatsAppService())->render($konseling, $template);

        $this->assertSame(
            'Ahmad Fauzan|XI RPL 1 Rekayasa Perangkat Lunak|19-11-2026|Terlambat|10|25|Siswa memahami arahan.|Proses|Ibu Nurhayati|SMK Nurul Qarnain',
            $message
        );
    }

    public function test_default_template_places_total_score_after_violation_point(): void
    {
        $this->assertStringContainsString(
            "Point Pelanggaran: {poin}\nTotal Skor: {total_skor}",
            WhatsAppService::DEFAULT_TEMPLATE
        );
    }

    public function test_legacy_template_gets_total_score_line_automatically(): void
    {
        $siswa = new Siswa(['nama_siswa' => 'Siswa Lama']);
        $siswa->setAttribute('total_skor', 30);
        $siswa->setRelation('kelas', null);

        $kategori = new JenisPelanggaran(['nama_pelanggaran' => 'Terlambat', 'poin' => 10]);

        $konseling = new Konseling();
        $konseling->setRelation('siswa', $siswa);
        $konseling->setRelation('kategori', $kategori);
        $konseling->setRelation('guruBk', new User(['nama' => 'Guru BK']));

        $message = (new WhatsAppService())->render(
            $konseling,
            "Poin: {poin}\r\nStatus: {status}"
        );

        $this->assertSame("Poin: 10\nTotal Skor: 30\nStatus: -", $message);
    }
}
