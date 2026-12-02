<div class="modal fade sw-modal-modern" id="modalEditKonseling" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form id="formEditKonseling" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit">
                <input type="hidden" name="id_konseling" id="edit_id_konseling" value="{{ old('id_konseling') }}">

                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-edit"></i> Ubah Data Konseling</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <div class="modal-body">
                    @if ($errors->any() && old('_modal') === 'edit')
                        <div class="sw-alert sw-alert-danger">
                            <i class="fa fa-exclamation-triangle"></i>
                            <div>Data belum valid. Periksa kembali kolom yang ditandai.</div>
                        </div>
                    @endif

                    @include('bk.konseling.partials.form-fields', [
                        'konseling' => null,
                        'showWhatsappTemplate' => false,
                        'fieldPrefix' => 'edit_',
                        'errorContext' => 'edit',
                    ])
                </div>

                <div class="modal-footer">
                    <button type="button" class="sw-btn-ghost" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="sw-btn-teal"><i class="fa fa-save"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
