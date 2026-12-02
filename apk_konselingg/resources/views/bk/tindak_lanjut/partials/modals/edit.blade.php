<div class="modal fade sw-modal-modern" id="modalEditTindakLanjut" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form id="formEditTindakLanjut" method="POST">@csrf @method('PUT')<input type="hidden" name="_modal"
                    value="edit"><input type="hidden" name="id_tindak_lanjut" id="edit_id_tindak_lanjut">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-edit"></i> Ubah Tindak Lanjut</h5><button type="button"
                        class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($errors->any() && old('_modal') === 'edit')
                        <div class="sw-alert sw-alert-danger"><i class="fa fa-exclamation-triangle"></i> Periksa kembali
                            kolom yang ditandai.</div>
                    @endif @include('bk.tindak_lanjut.partials.form-fields', [
                        'prefix' => 'edit_',
                        'context' => 'edit',
                    ])
                </div>
                <div class="modal-footer"><button type="button" class="sw-btn-ghost"
                        data-bs-dismiss="modal">Batal</button><button type="submit" class="sw-btn-teal"><i
                            class="fa fa-save"></i> Simpan Perubahan</button></div>
            </form>
        </div>
    </div>
</div>
