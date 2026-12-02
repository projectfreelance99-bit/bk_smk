<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\SimpleXlsxExporter;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;
use ZipArchive;

class LaporanGuruBkTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guru_bk_can_open_report_and_export_files(): void
    {
        $guru = User::create([
            'nama' => 'Guru BK Laporan',
            'username' => 'guru-bk-laporan-test',
            'password' => 'password-test',
            'role' => 'guru_bk',
        ]);

        $this->actingAs($guru)
            ->get(route('guru_bk.laporan'))
            ->assertOk()
            ->assertSee('Laporan Bimbingan dan Konseling')
            ->assertSee('Export Excel')
            ->assertSee('Export PDF');

        $this->actingAs($guru)
            ->get(route('guru_bk.laporan.export.excel'))
            ->assertOk()
            ->assertDownload();

        $pdf = $this->actingAs($guru)
            ->get(route('guru_bk.laporan.export.pdf'))
            ->assertOk()
            ->assertDownload();

        $this->assertSame('application/pdf', $pdf->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF-1.4', (string) $pdf->getContent());
    }

    public function test_generated_excel_contains_a_valid_workbook(): void
    {
        $path = SimpleXlsxExporter::create(
            ['No', 'Nama Siswa'],
            [[1, 'Siswa Penguji']],
            ['LAPORAN BK']
        );

        $zip = new ZipArchive;
        $this->assertTrue($zip->open($path) === true);
        $this->assertNotFalse($zip->locateName('xl/workbook.xml'));
        $this->assertNotFalse($zip->locateName('xl/worksheets/sheet1.xml'));
        $this->assertStringContainsString('Siswa Penguji', (string) $zip->getFromName('xl/worksheets/sheet1.xml'));
        $zip->close();
        unlink($path);
    }
}
