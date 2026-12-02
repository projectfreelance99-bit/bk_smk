<div class="modal fade wa-template-modal" id="modalEditTemplate" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form id="formEditTemplate" method="POST">@csrf @method('PUT')<input type="hidden" name="_modal"
                    value="edit"><input type="hidden" name="id_template" id="edit_id_template">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-edit text-success"></i> Edit Template WhatsApp</h5><button
                        type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">@include('bk.template_whatsapp.partials.form-fields', [
                    'prefix' => 'edit_',
                    'context' => 'edit',
                ])</div>
                <div class="modal-footer"><button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-success"><i
                            class="fa fa-save"></i> Simpan Perubahan</button></div>
            </form>
        </div>
    </div>
</div>
