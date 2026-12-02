<div class="modal fade wa-template-modal" id="modalTambahTemplate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form action="{{ route('guru_bk.template_whatsapp.store') }}" method="POST">@csrf<input type="hidden"
                    name="_modal" value="tambah">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fab fa-whatsapp text-success"></i> Tambah Template WhatsApp</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">@include('bk.template_whatsapp.partials.form-fields', [
                    'prefix' => 'create_',
                    'context' => 'tambah',
                ])</div>
                <div class="modal-footer"><button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-success"><i
                            class="fa fa-save"></i> Simpan Template</button></div>
            </form>
        </div>
    </div>
</div>
