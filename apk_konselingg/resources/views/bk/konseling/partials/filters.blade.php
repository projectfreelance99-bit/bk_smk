<div class="sw-filter-bar">
    <select class="sw-filter-select" id="swFilterStatus">
        <option value="">Semua Status</option>
        <option value="Proses">Proses</option>
        <option value="Selesai">Selesai</option>
    </select>

    <select class="sw-filter-select" id="swFilterJenis">
        <option value="">Semua Jenis Pelanggaran</option>
        @foreach ($jenisPelanggaran ?? [] as $jenis)
            <option value="{{ $jenis->nama_pelanggaran }}">{{ $jenis->nama_pelanggaran }}</option>
        @endforeach
    </select>

    <div class="sw-filter-search">
        <i class="fa fa-search"></i>
        <input type="text" id="swFilterKeyword" placeholder="Cari siswa / kelas / pelanggaran">
    </div>

    <button type="button" class="sw-filter-reset" id="swResetFilter" title="Reset filter">
        <i class="fa fa-redo"></i> Reset
    </button>

    <div class="sw-tahun">
        <span>Tahun Ajaran</span>
        <span class="sw-tahun-pill">
            <i class="fa fa-calendar"></i> {{ date('Y') }}/{{ date('Y') + 1 }}
        </span>
    </div>
</div>
