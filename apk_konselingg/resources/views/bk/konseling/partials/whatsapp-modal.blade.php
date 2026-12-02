<div class="modal fade sw-modal-modern" id="modalKirimWhatsapp" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form id="formKirimWhatsapp" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fab fa-whatsapp"></i> Kirim Pesan WhatsApp</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-success py-2">
                        Penerima: <strong id="waRecipientName">-</strong>
                        <span class="d-block" id="waRecipientNumber">-</span>
                    </div>
                    <div class="mb-3">
                        <label for="waTemplateSelect" class="form-label">Pilih Template</label>
                        <select name="template_id" id="waTemplateSelect" class="form-select">
                            <option value="">Format bawaan sistem</option>
                            @foreach ($whatsappTemplates ?? [] as $template)
                                <option value="{{ $template->id_template }}"
                                    {{ $template->is_default ? 'selected' : '' }}>
                                    {{ $template->nama_template }}{{ $template->is_default ? ' (Utama)' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="waCustomMessage" class="form-label">Isi Pesan</label>
                        <textarea name="pesan_custom" id="waCustomMessage" class="form-control" rows="13" maxlength="5000" required></textarea>
                        <small class="text-muted d-block mt-2">
                            Pesan boleh diubah sebelum dikirim. Variabel seperti <code>{nama_siswa}</code> akan diisi
                            otomatis.
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="sw-btn-ghost" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="sw-btn-teal"><i class="fab fa-whatsapp"></i> Kirim Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>
