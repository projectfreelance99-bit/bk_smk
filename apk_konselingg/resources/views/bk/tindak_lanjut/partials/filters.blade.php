<div class="sw-filter-bar"><select class="sw-filter-select" id="swFilterStatus">
        <option value="">Semua Status</option>
        <option value="Proses">Proses</option>
        <option value="Selesai">Selesai</option>
    </select>
    <div class="sw-filter-search"><i class="fa fa-search"></i><input type="text" id="swFilterKeyword"
            placeholder="Cari siswa / tindakan / hasil"></div><button type="button" class="sw-filter-reset"
        id="swResetFilter"><i class="fa fa-redo"></i> Reset</button>
    <div class="sw-tahun"><span>Tahun Ajaran</span><span class="sw-tahun-pill"><i class="fa fa-calendar"></i>
            {{ date('Y') }}/{{ date('Y') + 1 }}</span></div>
</div>
