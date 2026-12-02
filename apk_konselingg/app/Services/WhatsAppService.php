<?php

namespace App\Services;

use App\Models\Konseling;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public const DEFAULT_TEMPLATE = <<<'MESSAGE'
*SMK NURUL QARNAIN*
*BIMBINGAN DAN KONSELING SISWA*

Assalamu'alaikum Warahmatullahi Wabarakatuh.

Yth. Bapak/Ibu Orang Tua/Wali {nama_siswa}

Kami menyampaikan informasi konseling siswa berikut:

Nama Siswa: {nama_siswa}
Kelas: {kelas}
Tanggal: {tanggal}
Jenis Pelanggaran: {jenis_pelanggaran}
Point Pelanggaran: {poin}
Total Skor: {total_skor}
Status: {status}
Hasil Konseling: {hasil_konseling}

Mohon dukungan dan kerja sama Bapak/Ibu dalam memberikan arahan serta pendampingan kepada putra/putrinya.

Terima kasih atas perhatian dan kerja samanya.

Guru BK,
{nama_guru_bk}
MESSAGE;

    public function render(Konseling $konseling, ?string $template = null): string
    {
        $konseling->loadMissing(['siswa.kelas', 'kategori', 'guruBk']);

        $kelas = trim(implode(' ', array_filter([
            $konseling->siswa?->kelas?->tingkat,
            $konseling->siswa?->kelas?->nama_kelas,
            $konseling->siswa?->kelas?->jurusan,
        ])));

        $tanggal = $konseling->tanggal
            ? date('d-m-Y', strtotime((string) $konseling->tanggal))
            : '-';

        $status = match (strtolower((string) $konseling->status_kasus)) {
            'baru' => 'Baru',
            'proses' => 'Proses',
            'monitoring' => 'Monitoring',
            'selesai' => 'Selesai',
            default => $konseling->status_kasus ?: '-',
        };

        $totalSkor = $this->totalSkor($konseling);

        $messageTemplate = $this->withTotalSkorLine($template ?: self::DEFAULT_TEMPLATE);

        return strtr($messageTemplate, [
            '{nama_siswa}' => $konseling->siswa?->nama_siswa ?: '-',
            '{kelas}' => $kelas ?: '-',
            '{tanggal}' => $tanggal,
            '{jenis_pelanggaran}' => $konseling->kategori?->nama_pelanggaran ?: '-',
            '{poin}' => (string) ($konseling->kategori?->poin ?? 0),
            '{total_skor}' => (string) $totalSkor,
            '{hasil_konseling}' => $konseling->hasil_konseling ?: '-',
            '{status}' => $status,
            '{nama_guru_bk}' => $konseling->guruBk?->nama ?: auth()->user()?->nama ?: 'Guru BK',
            '{nama_sekolah}' => 'SMK Nurul Qarnain',
        ]);
    }

    private function withTotalSkorLine(string $template): string
    {
        if (str_contains($template, '{total_skor}')) {
            return $template;
        }

        return preg_replace(
            '/^(\h*\*?(?:Point|Poin)(?:\s+Pelanggaran)?\*?\s*:\s*\*?\{poin\}\*?\h*)\r?$/mi',
            "$1\nTotal Skor: {total_skor}",
            $template,
            1
        ) ?: $template;
    }

    private function totalSkor(Konseling $konseling): int
    {
        $siswa = $konseling->siswa;

        if (! $siswa) {
            return 0;
        }

        $loadedTotal = $siswa->getAttribute('total_skor');

        if ($loadedTotal !== null) {
            return (int) $loadedTotal;
        }

        if (! $siswa->exists) {
            return (int) ($konseling->kategori?->poin ?? 0);
        }

        return (int) Konseling::query()
            ->join('jenis_pelanggaran', 'jenis_pelanggaran.id', '=', 'konseling_siswa.id_kategori')
            ->where('konseling_siswa.id_siswa', $siswa->getKey())
            ->sum('jenis_pelanggaran.poin');
    }

    public function send(
        Konseling $konseling,
        ?string $template = null,
        ?string $targetNumber = null
    ): array {
        $konseling->loadMissing(['siswa.kelas', 'kategori', 'guruBk']);

        $targetNumber = trim((string) ($targetNumber ?: $konseling->siswa?->no_ortu));

        if ($targetNumber === '') {
            return ['success' => false, 'message' => 'Nomor WhatsApp orang tua belum tersedia.'];
        }

        $token = config('services.fonnte.token');

        if (empty($token)) {
            return ['success' => false, 'message' => 'Token Fonnte belum dikonfigurasi.'];
        }

        $nomor = $this->normalizeNumber($targetNumber);
        $pesan = $this->render($konseling, $template);

        try {
            $response = Http::withHeaders([
                'Authorization' => $token,
            ])->asForm()->post(config('services.fonnte.endpoint'), [
                'target' => $nomor,
                'message' => $pesan,
            ]);

            $payload = $response->json();
            $accepted = $response->successful() && ($payload['status'] ?? true) !== false;

            Log::info('FONNTE RESPONSE', [
                'nomor' => $nomor,
                'success' => $accepted,
                'response' => $payload,
            ]);

            return [
                'success' => $accepted,
                'message' => $accepted
                    ? 'Pesan WhatsApp berhasil dikirim.'
                    : ($payload['reason'] ?? $payload['detail'] ?? 'Pesan WhatsApp gagal dikirim.'),
            ];
        } catch (\Throwable $exception) {
            Log::error('FONNTE ERROR', ['message' => $exception->getMessage()]);

            return ['success' => false, 'message' => 'Tidak dapat terhubung ke layanan WhatsApp.'];
        }
    }

    private function normalizeNumber(string $number): string
    {
        $number = preg_replace('/[^0-9]/', '', $number) ?: '';

        if (str_starts_with($number, '0')) {
            return '62'.substr($number, 1);
        }

        return $number;
    }
}
