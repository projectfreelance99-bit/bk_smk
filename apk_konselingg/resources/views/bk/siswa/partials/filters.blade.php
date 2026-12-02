<div class="sw-filter-bar">
    <select class="sw-filter-select" id="swFilterKelas">
        <option value="">Semua Kelas</option>
        @foreach ($kelas ?? [] as $item)
            @php $label = trim(($item->tingkat ?? '').' '.($item->nama_kelas ?? '').' '.($item->jurusan ?? '')); @endphp
            <option value="{{ $label }}">{{ $label }}</option>
        @endforeach
    </select>
    <select class="sw-filter-select" id="swFilterJK">
        <option value="">Semua Jenis Kelamin</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
    </select>
    <div class="sw-filter-search"><i class="fa fa-search"></i><input type="text" id="swFilterKeyword"
            placeholder="Cari nama / no. WhatsApp"></div>
    <button type="button" class="sw-filter-reset" id="swResetFilter"><i class="fa fa-redo"></i> Reset</button>
    <div class="sw-tahun"><span>Tahun Ajaran</span><span class="sw-tahun-pill"><i class="fa fa-calendar"></i>
            {{ date('Y') }}/{{ date('Y') + 1 }}</span></div>
</div>
