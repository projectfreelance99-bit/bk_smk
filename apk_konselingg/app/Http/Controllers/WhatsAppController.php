<?php

namespace App\Http\Controllers;

use App\Models\Konseling;
use App\Models\TemplateWhatsapp;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class WhatsAppController extends Controller
{
    public function __construct(private readonly WhatsAppService $whatsAppService)
    {
    }

    public function send(Request $request, $id)
    {
        $validated = $request->validate([
            'template_id' => [
                'nullable',
                Rule::exists('template_whatsapp', 'id_template')
                    ->where(fn ($query) => $query->where('id_guru_bk', Auth::id())),
            ],
            'pesan_custom' => ['nullable', 'string', 'max:5000'],
        ]);

        $konseling = Konseling::with(['siswa.kelas', 'kategori', 'guruBk'])
            ->findOrFail($id);

        $messageTemplate = trim((string) ($validated['pesan_custom'] ?? ''));

        if ($messageTemplate === '' && ! empty($validated['template_id'])) {
            $messageTemplate = TemplateWhatsapp::query()
                ->where('id_guru_bk', Auth::id())
                ->findOrFail($validated['template_id'])
                ->isi_pesan;
        }

        if ($messageTemplate === '') {
            $messageTemplate = TemplateWhatsapp::query()
                ->where('id_guru_bk', Auth::id())
                ->where('is_default', true)
                ->value('isi_pesan');
        }

        $result = $this->whatsAppService->send($konseling, $messageTemplate ?: null);

        return back()->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }

    public function sendPelanggaran($pelanggaran)
    {
        return true;
    }
}
