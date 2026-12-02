<?php

namespace App\Http\Controllers;

use App\Models\TemplateWhatsapp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TemplateWhatsappController extends Controller
{
    public function index()
    {
        $templates = $this->ownedTemplates()
            ->orderByDesc('is_default')
            ->latest('id_template')
            ->get();

        $variables = [
            '{nama_siswa}' => 'Nama siswa',
            '{kelas}' => 'Kelas siswa',
            '{tanggal}' => 'Tanggal konseling',
            '{jenis_pelanggaran}' => 'Jenis pelanggaran',
            '{poin}' => 'Poin pelanggaran',
            '{total_skor}' => 'Total skor pelanggaran siswa',
            '{hasil_konseling}' => 'Hasil konseling',
            '{status}' => 'Status konseling',
            '{nama_guru_bk}' => 'Nama Guru BK',
            '{nama_sekolah}' => 'Nama sekolah',
        ];

        return view('bk.template_whatsapp.index', compact('templates', 'variables'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTemplate($request);

        DB::transaction(function () use ($validated) {
            $makeDefault = (bool) ($validated['is_default'] ?? false)
                || ! $this->ownedTemplates()->exists();

            if ($makeDefault) {
                $this->ownedTemplates()->update(['is_default' => false]);
            }

            TemplateWhatsapp::create([
                'id_guru_bk' => Auth::id(),
                'nama_template' => $validated['nama_template'],
                'isi_pesan' => $validated['isi_pesan'],
                'is_default' => $makeDefault,
            ]);
        });

        return back()->with('success', 'Template WhatsApp berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $template = $this->findOwned($id);
        $validated = $this->validateTemplate($request, $template->id_template);

        DB::transaction(function () use ($template, $validated) {
            $makeDefault = (bool) ($validated['is_default'] ?? false);

            if ($makeDefault) {
                $this->ownedTemplates()->update(['is_default' => false]);
            }

            $template->update([
                'nama_template' => $validated['nama_template'],
                'isi_pesan' => $validated['isi_pesan'],
                'is_default' => $makeDefault || $template->is_default,
            ]);
        });

        return back()->with('success', 'Template WhatsApp berhasil diperbarui.');
    }

    public function setDefault($id)
    {
        $template = $this->findOwned($id);

        DB::transaction(function () use ($template) {
            $this->ownedTemplates()->update(['is_default' => false]);
            $template->update(['is_default' => true]);
        });

        return back()->with('success', 'Template utama berhasil diubah.');
    }

    public function destroy($id)
    {
        $template = $this->findOwned($id);
        $wasDefault = $template->is_default;

        DB::transaction(function () use ($template, $wasDefault) {
            $template->delete();

            if ($wasDefault) {
                $this->ownedTemplates()->oldest('id_template')->first()?->update(['is_default' => true]);
            }
        });

        return back()->with('success', 'Template WhatsApp berhasil dihapus.');
    }

    private function validateTemplate(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'nama_template' => [
                'required',
                'string',
                'max:100',
                Rule::unique('template_whatsapp', 'nama_template')
                    ->where(fn ($query) => $query->where('id_guru_bk', Auth::id()))
                    ->ignore($ignoreId, 'id_template'),
            ],
            'isi_pesan' => ['required', 'string', 'max:5000'],
            'is_default' => ['nullable', 'boolean'],
        ]);
    }

    private function ownedTemplates()
    {
        return TemplateWhatsapp::query()->where('id_guru_bk', Auth::id());
    }

    private function findOwned($id): TemplateWhatsapp
    {
        return $this->ownedTemplates()->findOrFail($id);
    }
}
