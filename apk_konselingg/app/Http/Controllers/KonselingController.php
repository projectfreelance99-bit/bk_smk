<?php

namespace App\Http\Controllers;

use App\Models\JenisPelanggaran;
use App\Models\Konseling;
use App\Models\Siswa;
use App\Models\TemplateWhatsapp;
use App\Services\WhatsAppService;
use App\Support\ServerSideDataTable;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class KonselingController extends Controller
{
    public function __construct(private readonly WhatsAppService $whatsAppService) {}

    public function adminIndex(Request $request)
    {
        if ($request->has('draw')) {
            return $this->dataTable($request, 'admin.konseling.index');
        }

        $konseling = collect();

        return view(
            'admin.konseling.index',
            compact('konseling')
        );

    }

    public function index(Request $request)
    {

        $user = Auth::user();

        if ($user->role === 'admin') {

            return $this->adminIndex($request);

        }

        if ($user->role === 'guru_bk') {

            if ($request->has('draw')) {
                return $this->dataTable($request, 'bk.konseling.index');
            }

            $konseling = collect();

            $siswa = Siswa::with('kelas')
                ->orderBy('nama_siswa')
                ->get();

            $jenisPelanggaran = JenisPelanggaran::orderBy(
                'nama_pelanggaran'
            )
                ->get();

            $whatsappTemplates = TemplateWhatsapp::query()
                ->where('id_guru_bk', Auth::id())
                ->orderByDesc('is_default')
                ->orderBy('nama_template')
                ->get();

            return view(
                'bk.konseling.index',
                compact(
                    'konseling',
                    'siswa',
                    'jenisPelanggaran',
                    'whatsappTemplates'
                )
            );

        }

        if ($user->role === 'wali_kelas') {

            return $this->monitoring();

        }

        abort(403);

    }

    private function dataTable(Request $request, string $view)
    {
        $isAdmin = $view === 'admin.konseling.index';

        $columns = $isAdmin
            ? [
                null,
                null,
                ['search' => fn ($query, string $value) => $query->whereHas('siswa', fn ($siswa) => $siswa->where('nama_siswa', 'like', '%'.$value.'%'))],
                ['search' => fn ($query, string $value) => $query->whereHas('siswa.kelas', fn ($kelas) => $kelas->where('nama_kelas', 'like', '%'.$value.'%')->orWhere('tingkat', 'like', '%'.$value.'%')->orWhere('jurusan', 'like', '%'.$value.'%'))],
                ['search' => fn ($query, string $value) => $query->whereHas('kategori', fn ($kategori) => $kategori->where('nama_pelanggaran', 'like', '%'.$value.'%'))],
                ['search' => fn ($query, string $value) => $query->whereHas('guruBk', fn ($guru) => $guru->where('nama', 'like', '%'.$value.'%'))],
                'konseling_siswa.tanggal',
                'konseling_siswa.status_kasus',
                null,
            ]
            : [
                null,
                ['search' => fn ($query, string $value) => $query->whereHas('siswa', fn ($siswa) => $siswa->where('nama_siswa', 'like', '%'.$value.'%'))],
                ['search' => fn ($query, string $value) => $query->whereHas('siswa.kelas', fn ($kelas) => $kelas->where('nama_kelas', 'like', '%'.$value.'%')->orWhere('tingkat', 'like', '%'.$value.'%')->orWhere('jurusan', 'like', '%'.$value.'%'))],
                ['search' => fn ($query, string $value) => $query->whereHas('kategori', fn ($kategori) => $kategori->where('nama_pelanggaran', 'like', '%'.$value.'%'))],
                ['search' => fn ($query, string $value) => $query->whereHas('kategori', fn ($kategori) => $kategori->where('poin', 'like', '%'.$value.'%'))],
                null,
                ['search' => fn ($query, string $value) => $query->whereHas('siswa', fn ($siswa) => $siswa->where('no_ortu', 'like', '%'.$value.'%'))],
                'konseling_siswa.status_kasus',
                null,
            ];

        return ServerSideDataTable::response(
            $request,
            Konseling::with([
                'siswa' => fn ($query) => $query->withTotalSkor(),
                'siswa.kelas',
                'kategori',
                'guruBk',
            ]),
            $columns,
            function ($query, string $search) {
                $query->where('konseling_siswa.tanggal', 'like', '%'.$search.'%')
                    ->orWhere('konseling_siswa.status_kasus', 'like', '%'.$search.'%')
                    ->orWhere('konseling_siswa.hasil_konseling', 'like', '%'.$search.'%')
                    ->orWhereHas('siswa', function ($siswa) use ($search) {
                        $siswa->where('nama_siswa', 'like', '%'.$search.'%')
                            ->orWhere('no_ortu', 'like', '%'.$search.'%')
                            ->orWhereHas('kelas', fn ($kelas) => $kelas->where('tingkat', 'like', '%'.$search.'%')->orWhere('nama_kelas', 'like', '%'.$search.'%')->orWhere('jurusan', 'like', '%'.$search.'%'));
                    })
                    ->orWhereHas('kategori', fn ($kategori) => $kategori->where('nama_pelanggaran', 'like', '%'.$search.'%'))
                    ->orWhereHas('guruBk', fn ($guru) => $guru->where('nama', 'like', '%'.$search.'%')->orWhere('username', 'like', '%'.$search.'%'));
            },
            $view,
            'konseling',
            $isAdmin ? [] : [
                'siswa' => collect(),
                'jenisPelanggaran' => collect(),
                'whatsappTemplates' => collect(),
            ],
            'konseling_siswa.id_konseling'
        );
    }

    public function create()
    {

        if (Auth::user()->role !== 'guru_bk') {

            abort(403);

        }

        $siswa = Siswa::with('kelas')
            ->orderBy('nama_siswa')
            ->get();

        $jenisPelanggaran = JenisPelanggaran::orderBy(
            'nama_pelanggaran'
        )
            ->get();

        $whatsappTemplates = TemplateWhatsapp::query()
            ->where('id_guru_bk', Auth::id())
            ->orderByDesc('is_default')
            ->orderBy('nama_template')
            ->get();

        return view(
            'bk.konseling.create',
            compact(
                'siswa',
                'jenisPelanggaran',
                'whatsappTemplates'
            )
        );

    }

    public function store(Request $request)
    {

        if (Auth::user()->role !== 'guru_bk') {

            abort(403);

        }

        $validated = $request->validate([

            'id_siswa' => 'required|exists:siswa,id_siswa',

            'id_kategori' => 'required|exists:jenis_pelanggaran,id',

            'tanggal' => 'required|date',

            'hasil_konseling' => 'nullable|string',

            'status_kasus' => 'required|in:proses,selesai',

            'whatsapp_mode' => 'required|in:otomatis,manual',

            'no_whatsapp' => ['required', 'string', 'min:8', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],

            'template_whatsapp_id' => [
                'nullable',
                Rule::exists('template_whatsapp', 'id_template')
                    ->where(fn ($query) => $query->where('id_guru_bk', Auth::id())),
            ],

        ]);

        $konseling = Konseling::create([

            'id_siswa' => $validated['id_siswa'],

            'id_user_bk' => Auth::id(),

            'id_guru_bk' => Auth::id(),

            'id_kategori' => $validated['id_kategori'],

            'tanggal' => $validated['tanggal'],

            'hasil_konseling' => $validated['hasil_konseling'] ?? null,

            'status_kasus' => $validated['status_kasus'],

        ]);

        $template = null;

        if (! empty($validated['template_whatsapp_id'])) {
            $template = TemplateWhatsapp::query()
                ->where('id_guru_bk', Auth::id())
                ->find($validated['template_whatsapp_id']);
        }

        $template ??= TemplateWhatsapp::query()
            ->where('id_guru_bk', Auth::id())
            ->where('is_default', true)
            ->first();

        $sendResult = $this->whatsAppService->send(
            $konseling,
            $template?->isi_pesan,
            $validated['no_whatsapp']
        );

        $redirect = redirect()

            ->route('guru_bk.konseling.index')

            ->with(
                'success',
                $sendResult['success']
                    ? 'Data konseling berhasil ditambahkan dan notifikasi WhatsApp dikirim.'
                    : 'Data konseling berhasil ditambahkan.'
            );

        if (! $sendResult['success']) {
            $redirect->with('error', $sendResult['message']);
        }

        return $redirect;

    }

    public function show($id)
    {

        $konseling = Konseling::with([

            'siswa.kelas',

            'kategori',

            'guruBk',

            'tindakLanjut',

        ])
            ->findOrFail($id);

        return match (Auth::user()->role) {

            'admin' => view(
                'admin.konseling.show',
                compact('konseling')
            ),

            'guru_bk' => view(
                'bk.konseling.show',
                compact('konseling')
            ),

            default => abort(403),

        };

    }

    public function edit($id)
    {

        if (Auth::user()->role !== 'guru_bk') {

            abort(403);

        }

        $konseling = Konseling::findOrFail($id);

        $siswa = Siswa::with('kelas')
            ->orderBy('nama_siswa')
            ->get();

        $jenisPelanggaran = JenisPelanggaran::orderBy(
            'nama_pelanggaran'
        )
            ->get();

        return view(
            'bk.konseling.edit',
            compact(
                'konseling',
                'siswa',
                'jenisPelanggaran'
            )
        );

    }

    public function update(
        Request $request,
        $id
    ) {

        if (Auth::user()->role !== 'guru_bk') {

            abort(403);

        }

        $konseling = Konseling::findOrFail($id);

        $validated = $request->validate([

            'id_siswa' => 'required|exists:siswa,id_siswa',

            'id_kategori' => 'required|exists:jenis_pelanggaran,id',

            'tanggal' => 'required|date',

            'hasil_konseling' => 'nullable|string',

            'status_kasus' => 'required|in:proses,selesai',

        ]);

        $konseling->update([

            'id_siswa' => $validated['id_siswa'],

            'id_kategori' => $validated['id_kategori'],

            'tanggal' => $validated['tanggal'],

            'hasil_konseling' => $validated['hasil_konseling'] ?? null,

            'status_kasus' => $validated['status_kasus'],

        ]);

        return redirect()

            ->route('guru_bk.konseling.index')

            ->with(
                'success',
                'Data konseling berhasil diperbarui.'
            );

    }

    public function destroy($id)
    {

        if (Auth::user()->role !== 'guru_bk') {

            abort(403);

        }

        $konseling = Konseling::findOrFail($id);

        try {

            $konseling->delete();

            return redirect()

                ->route('guru_bk.konseling.index')

                ->with(
                    'success',
                    'Data konseling berhasil dihapus.'
                );

        } catch (QueryException $e) {

            return redirect()

                ->route('guru_bk.konseling.index')

                ->with(
                    'error',
                    'Data tidak dapat dihapus karena memiliki tindak lanjut.'
                );

        }

    }

    public function monitoring()
    {
        $konseling = Konseling::with([
            'siswa.kelas',
            'kategori',
            'guruBk',
        ])
            ->whereHas('siswa.kelas', function ($query) {
                $query->where('id_wali_kelas', Auth::id());
            })
            ->latest('id_konseling')
            ->get();

        $kelas = Auth::user()->kelasWali()
            ->orderBy('tingkat')
            ->orderBy('nama_kelas')
            ->get();

        return view(
            'walikelas.monitoring.index',
            compact('konseling', 'kelas')
        );
    }
}
