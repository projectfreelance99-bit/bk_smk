<div class="modal fade sw-modal-modern" id="modalTambahTindakLanjut" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <form action="{{ route('guru_bk.tindak_lanjut.store') }}" method="POST">@csrf<input type="hidden"
                    name="_modal" value="tambah">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa fa-clipboard-check"></i> Tambah Tindak Lanjut</h5><button
                        type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if ($errors->any() && old('_modal') === 'tambah')
                        <div class="sw-alert sw-alert-danger"><i class="fa fa-exclamation-triangle"></i> Periksa kembali
                            kolom yang ditandai.</div>
                    @endif @include('bk.tindak_lanjut.partials.form-fields', [
                        'prefix' => 'create_',
                        'context' => 'tambah',
                    ])
                </div>
                <div class="modal-footer"><button type="button" class="sw-btn-ghost"
                        data-bs-dismiss="modal">Batal</button><button type="submit" class="sw-btn-teal"><i
                            class="fa fa-save"></i> Simpan</button></div>
            </form>
        </div>
    </div>
</div>
