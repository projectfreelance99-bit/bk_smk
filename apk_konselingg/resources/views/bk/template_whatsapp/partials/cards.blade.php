<div class="wa-grid">
    @forelse($templates as $template)
        <article class="wa-card">
            <div class="wa-card-head">
                <div class="wa-card-title">{{ $template->nama_template }}</div>
                @if ($template->is_default)
                    <span class="wa-default"><i class="fa fa-star"></i> Utama</span>
                @endif
            </div>
            <div class="wa-preview">{{ $template->isi_pesan }}</div>
            <div class="wa-actions"><button type="button" class="wa-btn-light btnEditTemplate"
                    data-id="{{ $template->id_template }}" data-bs-toggle="modal" data-bs-target="#modalEditTemplate"><i
                        class="fa fa-edit"></i> Edit</button>
                @unless ($template->is_default)
                    <form action="{{ route('guru_bk.template_whatsapp.default', $template->id_template) }}" method="POST">
                        @csrf @method('PATCH')<button type="submit" class="wa-btn-light"><i class="fa fa-star"></i>
                            Jadikan Utama</button></form>
                @endunless
                <form action="{{ route('guru_bk.template_whatsapp.destroy', $template->id_template) }}" method="POST"
                    class="wa-delete-form">
                    @csrf @method('DELETE')<button type="submit" class="wa-btn-danger"><i class="fa fa-trash"></i>
                        Hapus</button></form>
            </div>
    </article>@empty<div class="wa-empty"><i class="fab fa-whatsapp"></i><strong>Belum ada template pribadi</strong>
            <div class="mt-2">Tambahkan template pertama untuk mengatur format notifikasi WhatsApp Anda.</div>
        </div>
    @endforelse
</div>
